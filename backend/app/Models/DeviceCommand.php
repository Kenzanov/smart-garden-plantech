<?php

namespace App\Models;

use Database\Factories\DeviceCommandFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_device', 'id_user', 'aksi', 'status', 'dibuat_pada'])]
class DeviceCommand extends Model
{
    /** @use HasFactory<DeviceCommandFactory> */
    use HasFactory;

    protected $table = 'device_commands';

    protected $primaryKey = 'id_command';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'dibuat_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (DeviceCommand $command) {
            $command->dibuat_pada ??= now();
        });
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'id_device', 'id_device');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        if ($this->status !== 'pending' || $this->dibuat_pada === null) {
            return false;
        }

        return $this->dibuat_pada->diffInSeconds(now()) > 60;
    }
}
