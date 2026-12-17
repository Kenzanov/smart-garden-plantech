<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminApiController extends Controller
{
    public function index(Request $request)
    {
        $model = $this->getModelFromRoute($request);

        if ($model === User::class) {
            return User::latest()->paginate($request->get('per_page', 15));
        }

        if ($model === Device::class) {
            return Device::with('user')->latest()->paginate($request->get('per_page', 15));
        }

        abort(404);
    }

    public function store(Request $request)
    {
        $model = $this->getModelFromRoute($request);

        if ($model === User::class) {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:8',
                'role' => ['required', Rule::in(['admin', 'user'])],
            ]);

            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password_hash' => $validated['password'],
                'role' => $validated['role'],
            ]);

            return response()->json($user, 201);
        }

        if ($model === Device::class) {
            $validated = $request->validate([
                'nama_perangkat' => 'required|string|max:100',
                'lokasi' => 'nullable|string|max:150',
                'id_user' => 'required|exists:users,id_user',
            ]);

            $plainKey = 'dev_'.Str::random(16);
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

            return response()->json([
                'device' => $device,
                'api_key' => $plainKey,
            ], 201);
        }

        abort(404);
    }

    public function show(Request $request, $id)
    {
        $model = $this->getModelFromRoute($request);

        if ($model === User::class) {
            return User::findOrFail($id);
        }

        if ($model === Device::class) {
            return Device::with('user', 'setting')->findOrFail($id);
        }

        abort(404);
    }

    public function update(Request $request, $id)
    {
        $model = $this->getModelFromRoute($request);

        if ($model === User::class) {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
                'password' => 'nullable|string|min:8',
                'role' => ['required', Rule::in(['admin', 'user'])],
            ]);

            $user->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password_hash' => $validated['password'] ? $validated['password'] : $user->password_hash,
            ]);

            return response()->json($user);
        }

        if ($model === Device::class) {
            $device = Device::findOrFail($id);

            $validated = $request->validate([
                'nama_perangkat' => 'required|string|max:100',
                'lokasi' => 'nullable|string|max:150',
                'id_user' => 'required|exists:users,id_user',
            ]);

            $device->update($validated);

            return response()->json($device);
        }

        abort(404);
    }

    public function destroy(Request $request, $id)
    {
        $model = $this->getModelFromRoute($request);

        if ($model === User::class) {
            $user = User::findOrFail($id);

            if ($user->id_user === Auth::id()) {
                return response()->json(['message' => 'Tidak bisa menghapus akun sendiri.'], 403);
            }

            $user->delete();

            return response()->json(null, 204);
        }

        if ($model === Device::class) {
            $device = Device::findOrFail($id);
            $device->delete();

            return response()->json(null, 204);
        }

        abort(404);
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with('user')->latest('waktu');

        if ($request->filled('from')) {
            $query->whereDate('waktu', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('waktu', '<=', $request->to);
        }
        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        return $query->paginate($request->get('per_page', 20));
    }

    private function getModelFromRoute(Request $request): string
    {
        $routeName = $request->route()->getName();

        if (str_contains($routeName, 'users')) {
            return User::class;
        }

        if (str_contains($routeName, 'devices')) {
            return Device::class;
        }

        abort(404);
    }
}
