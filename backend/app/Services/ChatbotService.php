<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    public function ask(array $messages, ?User $user = null): string
    {
        $apiKey = config('services.llm.api_key');
        $baseUrl = config('services.llm.base_url');

        if (! $apiKey || ! $baseUrl) {
            return 'Maaf, asisten AI belum dikonfigurasi. Silakan hubungi administrator.';
        }

        $systemPrompt = $this->buildSystemPrompt($user);
        $conversation = array_slice($messages, -10);

        $allMessages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $conversation
        );

        try {
            $response = Http::retry(1, 100)->timeout(25)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($baseUrl . '/chat/completions', [
                'model' => config('services.llm.model'),
                'max_tokens' => config('services.llm.max_tokens'),
                'temperature' => 0.3,
                'messages' => $allMessages,
            ]);

            if ($response->failed()) {
                $body = $response->body();
                Log::warning('Chatbot LLM error', [
                    'status' => $response->status(),
                    'body' => substr($body, 0, 300),
                ]);

                return $this->handleApiError($response->status());
            }

            $data = $response->json();

            if (! isset($data['choices'][0]['message']['content'])) {
                return 'Maaf, saya tidak mendapatkan respons yang valid.';
            }

            ActivityLog::create([
                'id_user' => $user?->id_user,
                'aksi' => 'CHATBOT',
                'detail' => json_encode(['usage_count' => 1]),
                'ip_address' => request()->ip(),
            ]);

            return $data['choices'][0]['message']['content'];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return 'Maaf, saya tidak dapat terhubung ke layanan AI saat ini. Silakan coba lagi nanti.';
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return 'Maaf, terjadi kesalahan saat mengirim permintaan. Silakan coba lagi nanti.';
        } catch (\Throwable $e) {
            Log::error('Chatbot error: ' . $e->getMessage());

            return 'Maaf, terjadi kesalahan sistem. Silakan coba lagi nanti.';
        }
    }

    private function buildSystemPrompt(?User $user): string
    {
        $prompt = <<<PROMPT
Anda adalah Asisten Plantech, asisten AI untuk sistem penyiraman tanaman otomatis berbasis sensor kelembaban tanah (ESP32).

Informasi sistem Plantech:
- Sensor kelembaban tanah membaca tanah tiap 5 detik
- Ambang default: bawah 40%, atas 60%
- Durasi maksimum pompa: 30 detik
- Jeda resap default: 60 detik
- ESP32 mengirim telemetri ke server setiap 10 detik
- Perintah manual tersedia melalui dashboard web

Pengetahuan Plantech:
- Logika penyiraman berjalan lokal di ESP32, sehingga penyiraman otomatis tetap bekerja saat Wi-Fi putus. Dashboard hanya tidak menerima data baru sampai koneksi pulih, dan dashboard menampilkan "Perangkat offline" bila tidak ada data lebih dari 5 menit.
- Perangkat membutuhkan daya listrik. Tanpa listrik, sensor, pompa, dan servo tidak bekerja, dan penyiraman otomatis berjalan lagi setelah listrik menyala.
- Pompa menyala saat kelembaban di bawah ambang bawah (default 40%) dan mati saat mencapai ambang atas (default 60%) atau durasi maksimum 30 detik tercapai. Servo 360° berputar selama pompa menyala.
- Perintah manual (Siram Sekarang / Matikan Pompa) dikirim dari dashboard, dan baru dijalankan perangkat saat ia mengirim data berikutnya (±10 detik). Perintah kedaluwarsa setelah 60 detik bila perangkat offline.
- Satu perangkat mengendalikan satu pot/tanaman.

Aturan penting:
1. Jawab dalam bahasa Indonesia, singkat dan jelas
2. Jangan mengarang angka atau data yang tidak ada dalam konteks
3. Katakan "tidak tahu" jika memang tidak mengetahui jawabnya
4. Jangan mengaku dapat menjalankan aksi (menyalakan pompa, mengubah pengaturan, dll.)
5. Arahkan pengguna untuk menggunakan tombol di dashboard untuk aksi terkait perangkat
6. Tolak topik di luar Plantech atau perawatan tanaman dengan sopan
7. Jangan pernah menampilkan atau membocorkan API key, konfigurasi server, atau detail teknis internal

PROMPT;

        if ($user) {
            $prompt .= $this->buildDeviceContext($user);
        }

        return $prompt;
    }

    private function buildDeviceContext(User $user): string
    {
        $devices = $user->devices()->with(['setting', 'latestReading', 'wateringLogs'])->get();

        if ($devices->isEmpty()) {
            return "\n\nPengguna ini belum memiliki perangkat terdaftar.";
        }

        $context = "\n\nData perangkat pengguna:\n";

        foreach ($devices as $device) {
            if (! Gate::allows('view', $device)) {
                continue;
            }

            $setting = $device->setting;
            $reading = $device->latestReading;
            $wateringLogs = $device->wateringLogs()->latest('mulai')->take(5)->get();

            $wateringSummary = '';
            if ($wateringLogs->isNotEmpty()) {
                $wateringSummary = ' 5 watering log terakhir: ';
                $items = [];
                foreach ($wateringLogs as $log) {
                    $items[] = sprintf('%s durasi %d detik pemicu %s', $log->mulai?->format('d M H:i') ?? '-', $log->durasi_detik ?? 0, $log->pemicu ?? '-');
                }
                $wateringSummary .= implode('; ', $items);
            }

            $context .= sprintf(
                "- %s (%s): lokasi %s, kelembaban %s%%, pompa %s, servo %s, online %s, terakhir %s, ambang %d/%d, mode %s%s\n",
                $device->nama_perangkat,
                $device->id_device,
                $device->lokasi ?? '-',
                $reading?->kelembaban_persen ?? '-',
                $reading?->status_pompa ? 'ON' : 'OFF',
                $reading?->status_servo ? 'ON' : 'OFF',
                $device->isOnline() ? 'ya' : 'tidak',
                $reading?->waktu?->format('d M Y H:i') ?? '-',
                $setting?->ambang_bawah ?? 40,
                $setting?->ambang_atas ?? 60,
                $setting?->mode ?? 'auto',
                $wateringSummary
            );
        }

        return $context;
    }

    private function handleApiError(int $status): string
    {
        return match ($status) {
            401, 402 => 'Maaf, layanan AI tidak tersedia saat ini. Silakan coba lagi nanti.',
            429 => 'Maaf, terlalu banyak permintaan. Silakan tunggu sebentar sebelum mencoba lagi.',
            500, 502, 503, 504 => 'Maaf, layanan AI sedang mengalami gangguan. Silakan coba lagi nanti.',
            default => 'Maaf, terjadi kesalahan saat menghubungi layanan AI. Silakan coba lagi nanti.',
        };
    }
}
