<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DeviceCommand;
use App\Models\SensorReading;
use App\Models\WateringLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\MessageBag;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $devices = $user->devices()->with(['setting', 'latestReading'])->get();

        return view('dashboard', compact('devices'));
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $devices = $user->devices()->with('setting')->get();

        $selectedDeviceId = $request->get('device_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $readings = collect();
        $wateringLogs = collect();
        $device = null;
        $settings = null;

        if ($selectedDeviceId) {
            $device = $devices->firstWhere('id_device', $selectedDeviceId);

            if ($device) {
                if ($startDate && $endDate && $endDate < $startDate) {
                    $errors = new MessageBag([
                        'end_date' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
                    ]);

                    return view('riwayat', compact('devices', 'readings', 'wateringLogs', 'selectedDeviceId', 'startDate', 'endDate', 'settings', 'device'))
                        ->with('errors', $errors);
                }

                if (! $startDate) {
                    $startDate = now()->subDays(6)->format('Y-m-d');
                }
                if (! $endDate) {
                    $endDate = now()->format('Y-m-d');
                }

                $settings = $device->setting;

                $query = SensorReading::where('id_device', $selectedDeviceId);

                if ($startDate) {
                    $query->where('waktu', '>=', $startDate.' 00:00:00');
                }
                if ($endDate) {
                    $query->where('waktu', '<=', $endDate.' 23:59:59');
                }

                $readings = $query->orderBy('waktu', 'asc')->get();

                $wateringQuery = WateringLog::where('id_device', $selectedDeviceId);

                if ($startDate) {
                    $wateringQuery->where('mulai', '>=', $startDate.' 00:00:00');
                }
                if ($endDate) {
                    $wateringQuery->where('mulai', '<=', $endDate.' 23:59:59');
                }

                $wateringLogs = $wateringQuery->orderBy('mulai', 'desc')->get();
            }
        }

        return view('riwayat', compact('devices', 'readings', 'wateringLogs', 'selectedDeviceId', 'startDate', 'endDate', 'settings', 'device'));
    }

    public function pengaturan(Request $request)
    {
        $user = Auth::user();
        $devices = $user->devices()->with('setting')->get();

        $selectedDeviceId = $request->get('device_id');
        $device = null;
        $settings = null;

        if ($selectedDeviceId) {
            $device = $devices->firstWhere('id_device', $selectedDeviceId);
            if ($device) {
                $settings = $device->setting;
            }
        }

        return view('pengaturan', compact('devices', 'device', 'settings', 'selectedDeviceId'));
    }

    public function updatePengaturan(Request $request, $idDevice)
    {
        $user = Auth::user();

        try {
            $device = $user->devices()->findOrFail($idDevice);
        } catch (ModelNotFoundException $e) {
            abort(403, 'Perangkat tidak ditemukan atau bukan milik Anda.');
        }

        $validated = $request->validate([
            'ambang_bawah' => 'required|integer|min:0|max:99',
            'ambang_atas' => 'required|integer|min:1|max:100',
            'durasi_maks_pompa' => 'required|integer|min:1|max:3600',
            'jeda_resap' => 'required|integer|min:1|max:3600',
            'mode' => 'required|in:auto,manual',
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
            return back()->withErrors(['ambang_bawah' => 'Ambang bawah harus lebih kecil dari ambang atas.'])->withInput();
        }

        $oldSettings = $device->setting ? $device->setting->toArray() : null;

        DB::transaction(function () use ($device, $validated, $oldSettings, $user, $request) {
            $setting = $device->setting()->updateOrCreate(
                ['id_device' => $device->id_device],
                $validated
            );

            $detail = [
                'device' => $device->nama_perangkat,
                'old' => $oldSettings,
                'new' => $setting->toArray(),
            ];

            // Add field-by-field diff for changed fields
            $changed = [];
            if ($oldSettings) {
                foreach (['ambang_bawah', 'ambang_atas', 'durasi_maks_pompa', 'jeda_resap', 'mode'] as $field) {
                    if (($oldSettings[$field] ?? null) !== ($setting->$field ?? null)) {
                        $changed[$field] = [
                            'old' => $oldSettings[$field] ?? null,
                            'new' => $setting->$field ?? null,
                        ];
                    }
                }
            }
            $detail['changed'] = $changed;

            ActivityLog::create([
                'id_user' => $user->id_user,
                'aksi' => 'UBAH_AMBANG',
                'detail' => json_encode($detail),
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function getDeviceData($idDevice)
    {
        $user = Auth::user();
        $device = $user->devices()->with(['setting', 'latestReading', 'commands' => function ($q) {
            $q->latest('dibuat_pada')->limit(5);
        }])->findOrFail($idDevice);

        $latestReading = $device->latestReading;
        $isOnline = $device->isOnline();
        $lastSeen = $device->last_seen ? $device->last_seen->format('d/m/Y H:i:s') : '-';

        $pendingCommand = $device->commands->firstWhere('status', 'pending');

        if ($pendingCommand && $pendingCommand->isExpired()) {
            $pendingCommand->update(['status' => 'expired']);
            $pendingCommand = null;
        }

        return response()->json([
            'device' => [
                'id_device' => $device->id_device,
                'nama_perangkat' => $device->nama_perangkat,
                'is_online' => $isOnline,
                'last_seen' => $lastSeen,
                'status_pompa' => $latestReading?->status_pompa ?? false,
                'status_servo' => $latestReading?->status_servo ?? false,
                'kelembaban' => $latestReading?->kelembaban_persen ?? null,
                'waktu_baca' => $latestReading?->waktu?->format('d/m/Y H:i:s') ?? '-',
                'sensor_error' => $latestReading ? ($latestReading->kelembaban_persen < 0 || $latestReading->kelembaban_persen > 100) : false,
                'settings' => $device->setting ? [
                    'ambang_bawah' => $device->setting->ambang_bawah,
                    'ambang_atas' => $device->setting->ambang_atas,
                ] : [
                    'ambang_bawah' => 40,
                    'ambang_atas' => 60,
                ],
            ],
            'pending_command' => $pendingCommand ? [
                'id_command' => $pendingCommand->id_command,
                'aksi' => $pendingCommand->aksi,
                'status' => $pendingCommand->status,
                'dibuat_pada' => $pendingCommand->dibuat_pada->format('d/m/Y H:i:s'),
            ] : null,
        ]);
    }

    public function sendCommand(Request $request, $idDevice)
    {
        $user = Auth::user();
        $device = $user->devices()->findOrFail($idDevice);

        $validated = $request->validate([
            'aksi' => 'required|in:pump_on,pump_off',
        ]);

        $existingPending = DeviceCommand::where('id_device', $idDevice)
            ->where('status', 'pending')
            ->first();

        if ($existingPending && ! $existingPending->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Masih ada perintah menunggu eksekusi.',
                'command' => $existingPending,
            ], 409);
        }

        if ($existingPending) {
            $existingPending->update(['status' => 'expired']);
        }

        $command = DeviceCommand::create([
            'id_device' => $idDevice,
            'id_user' => $user->id_user,
            'aksi' => $validated['aksi'],
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'id_user' => $user->id_user,
            'aksi' => 'PERINTAH_MANUAL',
            'detail' => json_encode([
                'device' => $device->nama_perangkat,
                'command_id' => $command->id_command,
                'aksi' => $validated['aksi'],
            ]),
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Perintah dikirim.',
            'command' => $command,
        ]);
    }

    public function getChartData($idDevice)
    {
        $user = Auth::user();
        $device = $user->devices()->with('setting')->findOrFail($idDevice);

        $startDate = request('start_date').' 00:00:00';
        $endDate = request('end_date').' 23:59:59';

        $readings = SensorReading::where('id_device', $idDevice)
            ->whereBetween('waktu', [$startDate, $endDate])
            ->orderBy('waktu', 'asc')
            ->get(['waktu', 'kelembaban_persen']);

        return response()->json([
            'labels' => $readings->map(fn ($r) => $r->waktu->format('d/m H:i'))->toArray(),
            'data' => $readings->map(fn ($r) => (float) $r->kelembaban_persen)->toArray(),
            'ambang_bawah' => $device->setting?->ambang_bawah ?? 40,
            'ambang_atas' => $device->setting?->ambang_atas ?? 60,
        ]);
    }
}
