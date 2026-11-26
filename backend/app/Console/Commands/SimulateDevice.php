<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\DeviceSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class SimulateDevice extends Command
{
    protected $signature = 'device:simulate {api_key} {--duration=300 : Durasi simulasi dalam detik} {--interval=10 : Interval telemetri dalam detik}';

    protected $description = 'Simulasi perangkat ESP32 untuk demo dashboard tanpa hardware';

    public function handle(): int
    {
        $apiKey = $this->argument('api_key');
        $duration = (int) $this->option('duration');
        $interval = (int) $this->option('interval');

        $devices = Device::all();
        $device = null;

        foreach ($devices as $d) {
            if (Hash::check($apiKey, $d->api_key_hash)) {
                $device = $d;
                break;
            }
        }

        if (! $device) {
            $this->error("Perangkat dengan API key '{$apiKey}' tidak ditemukan.");

            return self::FAILURE;
        }

        $setting = $device->setting ?? DeviceSetting::create(['id_device' => $device->id_device]);

        $this->info("Memulai simulasi untuk: {$device->nama_perangkat} (ID: {$device->id_device})");
        $this->info("Pengaturan: ambang_bawah={$setting->ambang_bawah}%, ambang_atas={$setting->ambang_atas}%, durasi_maks={$setting->durasi_maks_pompa}s, jeda={$setting->jeda_resap}s, mode={$setting->mode}");
        $this->info("Durasi: {$duration}s, Interval: {$interval}s");
        $this->newLine();

        $kelembaban = 70.0;
        $pompaMenyala = false;
        $servoMenyala = false;
        $waktuPompaMulai = null;
        $statusSensor = true;
        $startTime = time();
        $endTime = $startTime + $duration;
        $iteration = 0;

        while (time() < $endTime) {
            $iteration++;

            // Simulasi kelembaban turun naik
            if ($pompaMenyala) {
                // Saat pompa menyala, kelembaban naik (air masuk)
                $kelembaban = min(100, $kelembaban + rand(3, 8));
            } else {
                // Saat pompa mati, kelembaban turun (uap/mengering)
                $kelembaban = max(0, $kelembaban - rand(1, 4));
            }

            // Logika state machine ESP32
            $prevPompaMenyala = $pompaMenyala;

            if ($setting->mode === 'auto') {
                if (! $pompaMenyala && $kelembaban < $setting->ambang_bawah && $statusSensor) {
                    $pompaMenyala = true;
                    $servoMenyala = true;
                    $waktuPompaMulai = time();
                    $this->warn("[ITERASI {$iteration}] POMPA MENYALA (kelembaban {$kelembaban}% < ambang_bawah {$setting->ambang_bawah}%)");
                } elseif ($pompaMenyala) {
                    $durasiPompa = time() - $waktuPompaMulai;
                    if ($kelembaban >= $setting->ambang_atas || $durasiPompa >= $setting->durasi_maks_pompa) {
                        $pompaMenyala = false;
                        $servoMenyala = false;
                        $alasan = $kelembaban >= $setting->ambang_atas ? "kelembaban {$kelembaban}% >= ambang_atas {$setting->ambang_atas}%" : "durasi maksimum {$setting->durasi_maks_pompa}s tercapai";
                        $this->warn("[ITERASI {$iteration}] POMPA MATI ({$alasan})");
                    }
                }
            }

            // Cek perintah manual dari server
            $command = $this->fetchAndExecuteCommand($apiKey, $device, $pompaMenyala, $servoMenyala, $waktuPompaMulai);
            if ($command !== null) {
                [$pompaMenyala, $servoMenyala, $waktuPompaMulai] = $command;
            }

            // Kirim telemetri
            $response = $this->sendTelemetry($apiKey, [
                'kelembaban_persen' => round($kelembaban, 1),
                'nilai_adc' => (int) (4095 * (1 - $kelembaban / 100)),
                'status_pompa' => $pompaMenyala,
                'status_servo' => $servoMenyala,
                'status_sensor' => $statusSensor,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Eksekusi perintah dari server jika ada
                if (isset($data['perintah'])) {
                    $this->info("[ITERASI {$iteration}] Perintah dari server: {$data['perintah']['aksi']} (ID: {$data['perintah']['id_command']})");
                    [$pompaMenyala, $servoMenyala, $waktuPompaMulai] = $this->executeCommand($data['perintah']['aksi'], $pompaMenyala, $servoMenyala, $waktuPompaMulai);
                }
            } else {
                $this->error("[ITERASI {$iteration}] Gagal kirim telemetri: ".$response->status());
            }

            // Tampilkan status
            $statusPompa = $pompaMenyala ? 'ON' : 'OFF';
            $statusServo = $servoMenyala ? 'ON' : 'OFF';
            $this->line("[ITERASI {$iteration}] Kelembaban: {$kelembaban}% | Pompa: {$statusPompa} | Servo: {$statusServo} | Sensor: ".($statusSensor ? 'OK' : 'ERROR'));

            sleep($interval);
        }

        $this->newLine();
        $this->info("Simulasi selesai setelah {$iteration} iterasi.");

        return self::SUCCESS;
    }

    private function executeCommand(string $aksi, bool $pompaMenyala, bool $servoMenyala, ?int $waktuPompaMulai): array
    {
        if ($aksi === 'pump_on') {
            $pompaMenyala = true;
            $servoMenyala = true;
            $waktuPompaMulai = time();
            $this->warn('[EXECUTE] POMPA MENYALA (perintah manual)');
        } elseif ($aksi === 'pump_off') {
            $pompaMenyala = false;
            $servoMenyala = false;
            $this->warn('[EXECUTE] POMPA MATI (perintah manual)');
        }

        return [$pompaMenyala, $servoMenyala, $waktuPompaMulai];
    }

    private function sendTelemetry(string $apiKey, array $payload)
    {
        return Http::withHeaders([
            'X-Device-Key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post(config('app.url').'/api/device/telemetry', $payload);
    }

    private function fetchAndExecuteCommand(string $apiKey, Device $device, bool $pompaMenyala, bool $servoMenyala, ?int $waktuPompaMulai): ?array
    {
        // Polling untuk perintah manual tidak diperlukan karena server mengembalikan perintah di respons telemetri
        return null;
    }
}
