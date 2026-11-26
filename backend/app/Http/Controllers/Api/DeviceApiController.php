<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\SensorReading;
use App\Models\WateringLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DeviceApiController extends Controller
{
    public function latest(Request $request, $id)
    {
        $device = $this->getAuthorizedDevice($id);

        $latestReading = $device->latestReading;

        return response()->json([
            'kelembaban' => $latestReading?->kelembaban_persen,
            'status_pompa' => $latestReading?->status_pompa ?? false,
            'status_servo' => $latestReading?->status_servo ?? false,
            'status_online' => $device->isOnline(),
            'waktu' => $latestReading?->waktu?->toISOString(),
        ]);
    }

    public function readings(Request $request, $id)
    {
        $device = $this->getAuthorizedDevice($id);

        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $query = SensorReading::where('id_device', $device->id_device);

        if ($request->filled('from')) {
            $query->where('waktu', '>=', $request->from.' 00:00:00');
        }
        if ($request->filled('to')) {
            $query->where('waktu', '<=', $request->to.' 23:59:59');
        }

        $readings = $query->orderBy('waktu', 'asc')
            ->get(['waktu', 'kelembaban_persen', 'status_pompa', 'status_servo', 'nilai_adc']);

        return response()->json($readings);
    }

    public function wateringLogs(Request $request, $id)
    {
        $device = $this->getAuthorizedDevice($id);

        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $query = WateringLog::where('id_device', $device->id_device);

        if ($request->filled('from')) {
            $query->where('mulai', '>=', $request->from.' 00:00:00');
        }
        if ($request->filled('to')) {
            $query->where('mulai', '<=', $request->to.' 23:59:59');
        }

        $logs = $query->orderBy('mulai', 'desc')
            ->get(['mulai', 'selesai', 'durasi_detik', 'pemicu', 'kelembaban_awal', 'kelembaban_akhir']);

        return response()->json($logs);
    }

    public function updateSettings(Request $request, $id)
    {
        $device = $this->getAuthorizedDevice($id);

        $validated = $request->validate([
            'ambang_bawah' => 'required|integer|min:0|max:99',
            'ambang_atas' => 'required|integer|min:1|max:100',
            'durasi_maks_pompa' => 'required|integer|min:1|max:3600',
            'jeda_resap' => 'required|integer|min:1|max:3600',
            'mode' => ['required', Rule::in(['auto', 'manual'])],
        ], [
            'ambang_bawah.required' => 'Ambang bawah wajib diisi.',
            'ambang_bawah.min' => 'Ambang bawah minimal 0.',
            'ambang_bawah.max' => 'Ambang bawah maksimal 99.',
            'ambang_atas.required' => 'Ambang atas wajib diisi.',
            'ambang_atas.min' => 'Ambang atas minimal 1.',
            'ambang_atas.max' => 'Ambang atas maksimal 100.',
            'durasi_maks_pompa.required' => 'Durasi maksimal pompa wajib diisi.',
            'durasi_maks_pompa.min' => 'Durasi maksimal pompa minimal 1 detik.',
            'durasi_maks_pompa.max' => 'Durasi maksimal pompa maksimal 3600 detik.',
            'jeda_resap.required' => 'Jeda resap wajib diisi.',
            'jeda_resap.min' => 'Jeda resap minimal 1 detik.',
            'jeda_resap.max' => 'Jeda resap maksimal 3600 detik.',
            'mode.required' => 'Mode wajib dipilih.',
            'mode.in' => 'Mode tidak valid.',
        ]);

        if ($validated['ambang_bawah'] >= $validated['ambang_atas']) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => ['ambang_bawah' => ['Ambang bawah harus lebih kecil dari ambang atas.']],
            ], 422);
        }

        $setting = $device->setting()->updateOrCreate(
            ['id_device' => $device->id_device],
            $validated
        );

        return response()->json($setting);
    }

    public function sendCommand(Request $request, $id)
    {
        $device = $this->getAuthorizedDevice($id);

        $validated = $request->validate([
            'aksi' => ['required', Rule::in(['pump_on', 'pump_off'])],
        ]);

        $existingPending = DeviceCommand::where('id_device', $id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending && ! $existingPending->isExpired()) {
            return response()->json([
                'message' => 'Masih ada perintah menunggu eksekusi.',
                'command' => $existingPending,
            ], 409);
        }

        if ($existingPending) {
            $existingPending->update(['status' => 'expired']);
        }

        $command = DeviceCommand::create([
            'id_device' => $device->id_device,
            'id_user' => Auth::id(),
            'aksi' => $validated['aksi'],
            'status' => 'pending',
        ]);

        return response()->json([
            'id_command' => $command->id_command,
            'status' => 'pending',
        ], 202);
    }

    public function commandStatus(Request $request, $id, $commandId)
    {
        $device = $this->getAuthorizedDevice($id);

        $command = DeviceCommand::where('id_device', $device->id_device)
            ->where('id_command', $commandId)
            ->firstOrFail();

        return response()->json([
            'id_command' => $command->id_command,
            'aksi' => $command->aksi,
            'status' => $command->status,
            'dibuat_pada' => $command->dibuat_pada->toISOString(),
        ]);
    }

    private function getAuthorizedDevice($id): Device
    {
        $device = Device::findOrFail($id);

        if ($device->id_user !== Auth::id()) {
            abort(403, 'Perangkat tidak milik Anda.');
        }

        return $device;
    }
}
