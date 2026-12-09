<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteStop extends Model
{
    protected $fillable = [
        'route_id',
        'stop_name',
        'stop_type',
        'sequence_order',
        'offset_minutes',
        'latitude',
        'longitude',
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }
}
