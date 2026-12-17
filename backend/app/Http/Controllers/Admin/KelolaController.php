<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDeviceRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateDeviceRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KelolaController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'devices' => Device::count(),
            'online_devices' => Device::where('status_online', true)->count(),
            'readings_today' => DB::table('sensor_readings')
                ->whereDate('waktu', today())
                ->count(),
        ];

        return view('admin.kelola', compact('stats'));
    }

    public function users()
    {
        $users = User::latest()->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function storeUser(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password_hash' => $validated['password'],
            'role' => $validated['role'],
        ]);

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'create_user',
                'target_user_id' => $user->id_user,
                'target_user_email' => $user->email,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUser(UpdateUserRequest $request, $idUser)
    {
        $user = User::findOrFail($idUser);

        $validated = $request->validated();

        if ($user->id_user === auth()->id() && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Tidak dapat menurunkan peran akun Anda sendiri.'])->withInput();
        }

        $oldData = $user->only(['nama', 'email', 'role']);

        $user->update([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password_hash' => $validated['password'] ? $validated['password'] : $user->password_hash,
        ]);

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'update_user',
                'target_user_id' => $user->id_user,
                'old' => $oldData,
                'new' => $user->only(['nama', 'email', 'role']),
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroyUser(Request $request, $idUser)
    {
        $user = User::findOrFail($idUser);

        if ($user->id_user === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus akun sendiri.']);
        }

        $userData = $user->only(['id_user', 'nama', 'email']);
        $user->delete();

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'delete_user',
                'deleted_user' => $userData,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function devices()
    {
        $devices = Device::with('user')->latest()->paginate(15);
        $users = User::orderBy('nama')->get(['id_user', 'nama', 'email']);

        return view('admin.devices', compact('devices', 'users'));
    }

    public function storeDevice(StoreDeviceRequest $request)
    {
        $validated = $request->validated();

        $plainKey = $validated['api_key'] ?? 'dev_'.Str::random(36);
        $apiKeyHash = Hash::make($plainKey);

        $device = DB::transaction(function () use ($validated, $apiKeyHash) {
            $device = Device::create([
                'id_user' => $validated['id_user'],
                'nama_perangkat' => $validated['nama_perangkat'],
                'lokasi' => $validated['lokasi'],
                'api_key_hash' => $apiKeyHash,
            ]);

            DeviceSetting::create([
                'id_device' => $device->id_device,
                'ambang_bawah' => 40,
                'ambang_atas' => 60,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'auto',
            ]);

            return $device;
        });

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'create_device',
                'device_id' => $device->id_device,
                'device_name' => $device->nama_perangkat,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.devices')->with('success', 'Perangkat berhasil ditambahkan.')->with('api_key', $plainKey);
    }

    public function updateDevice(UpdateDeviceRequest $request, $idDevice)
    {
        $device = Device::findOrFail($idDevice);

        $validated = $request->validated();

        $oldData = $device->only(['id_user', 'nama_perangkat', 'lokasi']);

        $device->update($validated);

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'update_device',
                'device_id' => $device->id_device,
                'old' => $oldData,
                'new' => $device->only(['id_user', 'nama_perangkat', 'lokasi']),
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.devices')->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function regenerateApiKey(Request $request, $idDevice)
    {
        $device = Device::findOrFail($idDevice);

        $plainKey = 'dev_'.Str::random(36); // 40 chars total: 'dev_' (4) + 36 random = 40
        $apiKeyHash = Hash::make($plainKey);

        $device->update(['api_key_hash' => $apiKeyHash]);

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'regenerate_api_key',
                'device_id' => $device->id_device,
                'device_name' => $device->nama_perangkat,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.devices')->with('success', 'API Key berhasil dibuat ulang.')->with('api_key', $plainKey);
    }

    public function destroyDevice(Request $request, $idDevice)
    {
        $device = Device::findOrFail($idDevice);

        $deviceData = $device->only(['id_device', 'nama_perangkat', 'id_user']);
        $device->delete();

        ActivityLog::create([
            'id_user' => auth()->id(),
            'aksi' => 'KELOLA_DATA',
            'detail' => json_encode([
                'action' => 'delete_device',
                'deleted_device' => $deviceData,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.devices')->with('success', 'Perangkat berhasil dihapus.');
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with('user')->latest('waktu');

        if ($request->filled('from_date')) {
            $query->whereDate('waktu', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('waktu', '<=', $request->to_date);
        }

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        $logs = $query->paginate(20)->appends($request->query());

        return view('admin.activity-logs', compact('logs'));
    }
}
