<?php

namespace App\Models;

use Database\Factories\WateringLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_device', 'mulai', 'selesai', 'durasi_detik', 'pemicu', 'kelembaban_awal', 'kelembaban_akhir'])]
class WateringLog extends Model
{
    /** @use HasFactory<WateringLogFactory> */
    use HasFactory;

    protected $table = 'watering_logs';

    protected $primaryKey = 'id_log';

    public $incrementing = true;

    protected $keyType = 'int';

    protected function casts(): array
    {
        return [
            'mulai' => 'datetime',
            'selesai' => 'datetime',
            'durasi_detik' => 'integer',
            'kelembaban_awal' => 'decimal:2',
            'kelembaban_akhir' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'id_device', 'id_device');
    }
}
