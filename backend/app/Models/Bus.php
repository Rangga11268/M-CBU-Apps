<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    protected $fillable = [
        'fleet_code',
        'plate_number',
        'operator_brand',
        'bus_class',
        'total_seats',
        'image_url',
        'description',
        'facilities',
        'seat_layout',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'seat_layout' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
