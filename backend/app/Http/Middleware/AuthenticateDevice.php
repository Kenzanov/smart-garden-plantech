<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-Device-Key');

        if (! $apiKey) {
            return response()->json([
                'message' => 'Header X-Device-Key diperlukan.',
            ], 401);
        }

        $devices = Device::all();

        foreach ($devices as $device) {
            if (Hash::check($apiKey, $device->api_key_hash)) {
                $request->merge(['authenticated_device' => $device]);

                return $next($request);
            }
        }

        return response()->json([
            'message' => 'API Key tidak valid.',
        ], 401);
    }
}
