<?php

namespace App\Models;

use Database\Factories\DeviceSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_device', 'ambang_bawah', 'ambang_atas', 'durasi_maks_pompa', 'jeda_resap', 'mode'])]
class DeviceSetting extends Model
{
    /** @use HasFactory<DeviceSettingFactory> */
    use HasFactory;

    protected $table = 'device_settings';

    protected $primaryKey = 'id_setting';

    public $incrementing = true;

    protected $keyType = 'int';

    protected function casts(): array
    {
        return [
            'ambang_bawah' => 'integer',
            'ambang_atas' => 'integer',
            'durasi_maks_pompa' => 'integer',
            'jeda_resap' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'id_device', 'id_device');
    }
}
