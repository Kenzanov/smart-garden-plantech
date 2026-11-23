<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    protected $fillable = [
        'name',
        'plant_type',
        'soil_moisture',
        'status',
    ];
}
