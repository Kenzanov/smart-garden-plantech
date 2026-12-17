<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\DeviceSetting;
use App\Models\SensorReading;
use App\Models\User;
use App\Models\WateringLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $admin = User::factory()->admin()->create([
            'nama' => 'Admin Plantech',
            'email' => 'admin@plantech.test',
        ]);
        $this->command->info("Admin created: {$admin->email} / password");

        // 2. Two regular users
        $user1 = User::factory()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@plantech.test',
        ]);
        $this->command->info("User 1 created: {$user1->email} / password");

        $user2 = User::factory()->create([
            'nama' => 'Siti Rahayu',
            'email' => 'siti@plantech.test',
        ]);
        $this->command->info("User 2 created: {$user2->email} / password");

        // 3. Two devices (one per user) - generate plain API keys
        $plainKey1 = 'dev_'.Str::random(16);
        $plainKey2 = 'dev_'.Str::random(16);

        $device1 = Device::factory()->withPlainKey($plainKey1)->create(['id_user' => $user1->id_user]);
        $this->command->info("Device 1 created for {$user1->nama}: {$device1->nama_perangkat}");
        $this->command->info("  API Key (plaintext, shown once): {$plainKey1}");

        $device2 = Device::factory()->withPlainKey($plainKey2)->create(['id_user' => $user2->id_user]);
        $this->command->info("Device 2 created for {$user2->nama}: {$device2->nama_perangkat}");
        $this->command->info("  API Key (plaintext, shown once): {$plainKey2}");

        // 4. Default settings for each device
        DeviceSetting::factory()->create(['id_device' => $device1->id_device]);
        DeviceSetting::factory()->create(['id_device' => $device2->id_device]);

        // 5. ~200 sensor readings per device (spread over 30 days)
        $this->command->info('Generating sensor readings...');
        foreach ([$device1, $device2] as $device) {
            $readings = SensorReading::factory()->count(200)->make(['id_device' => $device->id_device]);
            foreach ($readings as $reading) {
                $reading->save();
            }
        }

        // 6. Some watering logs
        $this->command->info('Generating watering logs...');
        foreach ([$device1, $device2] as $device) {
            WateringLog::factory()->count(8)->create(['id_device' => $device->id_device]);
        }

        // 7. A few device commands
        DeviceCommand::factory()->count(5)->create([
            'id_device' => $device1->id_device,
            'id_user' => $user1->id_user,
        ]);
        DeviceCommand::factory()->count(3)->create([
            'id_device' => $device2->id_device,
            'id_user' => $user2->id_user,
        ]);

        // 8. Activity logs
        ActivityLog::factory()->count(10)->create(['id_user' => $admin->id_user]);
        ActivityLog::factory()->count(5)->create(['id_user' => $user1->id_user]);
        ActivityLog::factory()->count(5)->create(['id_user' => $user2->id_user]);

        // 9. Akun dan perangkat Satrio (idempotent, untuk Smart Garden ESP32)
        $this->call(SatrioSeeder::class);

        $this->command->info('Seeding completed successfully!');
    }
}
