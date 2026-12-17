<?php

namespace App\Models;

use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_user', 'nama_perangkat', 'lokasi', 'api_key_hash', 'status_online', 'last_seen'])]
class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;

    protected $table = 'devices';

    protected $primaryKey = 'id_device';

    public $incrementing = true;

    protected $keyType = 'int';

    protected function casts(): array
    {
        return [
            'status_online' => 'boolean',
            'last_seen' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function setting()
    {
        return $this->hasOne(DeviceSetting::class, 'id_device', 'id_device')
            ->withDefault([
                'ambang_bawah' => 40,
                'ambang_atas' => 60,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'auto',
            ]);
    }

    public function sensorReadings()
    {
        return $this->hasMany(SensorReading::class, 'id_device', 'id_device');
    }

    public function wateringLogs()
    {
        return $this->hasMany(WateringLog::class, 'id_device', 'id_device');
    }

    public function commands()
    {
        return $this->hasMany(DeviceCommand::class, 'id_device', 'id_device');
    }

    public function latestReading()
    {
        return $this->hasOne(SensorReading::class, 'id_device', 'id_device')->latest('waktu');
    }

    public function isOnline(): bool
    {
        if (! $this->last_seen) {
            return false;
        }

        return $this->last_seen->diffInMinutes(now()) <= 5;
    }
}
