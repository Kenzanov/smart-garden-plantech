<?php

namespace App\Models;

use Database\Factories\SensorReadingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_device', 'kelembaban_persen', 'nilai_adc', 'status_pompa', 'status_servo', 'waktu'])]
class SensorReading extends Model
{
    /** @use HasFactory<SensorReadingFactory> */
    use HasFactory;

    protected $table = 'sensor_readings';

    protected $primaryKey = 'id_reading';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'kelembaban_persen' => 'decimal:2',
            'nilai_adc' => 'integer',
            'status_pompa' => 'boolean',
            'status_servo' => 'boolean',
            'waktu' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SensorReading $reading) {
            $reading->waktu ??= now();
        });
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'id_device', 'id_device');
    }
}
