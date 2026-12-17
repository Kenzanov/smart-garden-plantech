<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SatrioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan akun Satrio ada (idempotent: email unik, tidak duplikat)
        $user = User::updateOrCreate(
            ['email' => 'satrio@plantech.test'],
            [
                'nama' => 'Satrio',
                'role' => 'user',
                'password_hash' => bcrypt('password'),
            ]
        );
        $this->command->info("Akun Satrio: {$user->email} / kata sandi: password");

        // 2. Ambil API key dari .env (SATRIO_DEVICE_KEY); jika kosong, generate acak
        $plainKey = env('SATRIO_DEVICE_KEY');
        $dariEnv = ! empty($plainKey);

        if (! $dariEnv) {
            $plainKey = 'dev_'.Str::random(24);
            $this->command->info('SATRIO_DEVICE_KEY kosong di .env, membuat kunci acak.');
            $this->command->info("  API Key (plaintext, ditampilkan sekali): {$plainKey}");
        } else {
            $this->command->info('API key dimuat dari .env (SATRIO_DEVICE_KEY).');
        }

        // 3. Pastikan perangkat ada (idempotent: jangan buat duplikat, jangan ganti kunci lama)
        $device = Device::where('id_user', $user->id_user)
            ->where('nama_perangkat', 'Smart Garden Satrio')
            ->first();

        if ($device) {
            $device->update(['nama_perangkat' => 'Smart Garden Satrio']);
            $this->command->info("Perangkat sudah ada: {$device->nama_perangkat} (ID: {$device->id_device})");
            $this->command->info('  Kunci perangkat tetap dipertahankan (tidak diganti saat ulang).');
        } else {
            $device = Device::create([
                'id_user' => $user->id_user,
                'nama_perangkat' => 'Smart Garden Satrio',
                'lokasi' => null,
                'api_key_hash' => bcrypt($plainKey),
                'status_online' => false,
                'last_seen' => null,
            ]);
            $this->command->info("Perangkat baru dibuat: {$device->nama_perangkat} (ID: {$device->id_device})");
            if (! $dariEnv) {
                $this->command->info("  API Key (plaintext, ditampilkan sekali): {$plainKey}");
            }
        }

        // 4. Device settings default (idempotent via updateOrCreate)
        DeviceSetting::updateOrCreate(
            ['id_device' => $device->id_device],
            [
                'ambang_bawah' => 40,
                'ambang_atas' => 60,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'auto',
            ]
        );
        $this->command->info('Pengaturan default: ambang_bawah=40%, ambang_atas=60%, durasi_maks=30s, jeda_resap=60s, mode=auto');

        $this->command->info('SatrioSeeder selesai.');
    }
}
