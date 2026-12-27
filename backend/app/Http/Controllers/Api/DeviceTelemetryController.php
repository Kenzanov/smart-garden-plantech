<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\DeviceSetting;
use App\Models\SensorReading;
use App\Models\WateringLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceTelemetryController extends Controller
{
    public function store(Request $request)
    {
        $device = $request->get('authenticated_device');

        $validated = $request->validate([
            'kelembaban_persen' => 'required|numeric|between:0,100',
            'nilai_adc' => 'required|integer|between:0,4095',
            'status_pompa' => 'required|boolean',
            'status_servo' => 'required|boolean',
            'status_sensor' => 'required|boolean',
        ]);

        $sensorError = ! $validated['status_sensor'] || $validated['kelembaban_persen'] < 0 || $validated['kelembaban_persen'] > 100;

        DB::transaction(function () use ($device, $validated, $sensorError) {
            SensorReading::create([
                'id_device' => $device->id_device,
                'kelembaban_persen' => $validated['kelembaban_persen'],
                'nilai_adc' => $validated['nilai_adc'],
                'status_pompa' => $validated['status_pompa'],
                'status_servo' => $validated['status_servo'],
                'waktu' => now(),
            ]);

            $device->update([
                'status_online' => true,
                'last_seen' => now(),
            ]);

            // Server tidak memutuskan pompa ON/OFF (logika di ESP32), hanya mencatat perubahan status pompa
            $this->handleWateringLog($device, $validated['status_pompa'], $validated['kelembaban_persen'], $sensorError);
        });

        $setting = $device->setting;
        if (! $setting->exists) {
            $setting = DeviceSetting::create([
                'id_device' => $device->id_device,
                'ambang_bawah' => 40,
                'ambang_atas' => 60,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'auto',
            ]);
        }

        $pendingCommand = DeviceCommand::where('id_device', $device->id_device)
            ->where('status', 'pending')
            ->oldest('dibuat_pada')
            ->first();

        $commandToSend = null;
        if ($pendingCommand && ! $pendingCommand->isExpired()) {
            $pendingCommand->update(['status' => 'sent']);
            $commandToSend = [
                'id_command' => $pendingCommand->id_command,
                'aksi' => $pendingCommand->aksi,
            ];
        } elseif ($pendingCommand && $pendingCommand->isExpired()) {
            $pendingCommand->update(['status' => 'expired']);
        }

        return response()->json([
            'ambang_bawah' => $setting->ambang_bawah,
            'ambang_atas' => $setting->ambang_atas,
            'durasi_maks_pompa' => $setting->durasi_maks_pompa,
            'jeda_resap' => $setting->jeda_resap,
            'mode' => $setting->mode,
            'sensor_error' => $sensorError,
            'perintah' => $commandToSend,
        ], 201);
    }

    private function handleWateringLog(Device $device, bool $pompaSekarang, float $kelembabanSekarang, bool $sensorError): void
    {
        // Jika sensor error, tidak membuat watering log (hanya catat sensor reading dengan status_sensor=false)
        if ($sensorError) {
            return;
        }

        $activeLog = WateringLog::where('id_device', $device->id_device)
            ->whereNull('selesai')
            ->first();

        $pemicu = $device->setting?->mode === 'manual' ? 'manual' : 'auto';

        if ($pompaSekarang && ! $activeLog) {
            WateringLog::create([
                'id_device' => $device->id_device,
                'mulai' => now(),
                'pemicu' => $pemicu,
                'kelembaban_awal' => $kelembabanSekarang,
            ]);
        } elseif (! $pompaSekarang && $activeLog) {
            $duration = (int) $activeLog->mulai->diffInSeconds(now());

            $activeLog->update([
                'selesai' => now(),
                'durasi_detik' => $duration > 3600 ? null : $duration,
                'kelembaban_akhir' => $kelembabanSekarang,
            ]);
        }
    }
}
