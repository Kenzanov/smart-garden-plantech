<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\DeviceSetting;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:backfill-device-settings')]
#[Description('Membuat baris device_settings bawaan untuk perangkat yang belum punya')]
class BackfillDeviceSettings extends Command
{
    public function handle(): int
    {
        $devicesWithoutSettings = Device::doesntHave('setting')->get();

        if ($devicesWithoutSettings->isEmpty()) {
            $this->info('Semua perangkat sudah memiliki device_settings.');

            return self::SUCCESS;
        }

        $count = $devicesWithoutSettings->count();
        $this->info("Ditemukan {$count} perangkat tanpa device_settings. Membuat baris bawaan...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        DB::transaction(function () use ($devicesWithoutSettings, $bar) {
            foreach ($devicesWithoutSettings as $device) {
                DeviceSetting::create([
                    'id_device' => $device->id_device,
                    'ambang_bawah' => 40,
                    'ambang_atas' => 60,
                    'durasi_maks_pompa' => 30,
                    'jeda_resap' => 60,
                    'mode' => 'auto',
                ]);
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Berhasil membuat device_settings untuk {$count} perangkat.");

        return self::SUCCESS;
    }
}
