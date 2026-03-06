<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TripItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'day_number',
        'sort_order',
        'type',
        'itemable_type',
        'itemable_id',
        'title',
        'notes',
        'time_slot',
        'estimated_cost',
        'county_name',
        'image_url',
        'booking_url',
        'detail_url',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function itemable(): MorphTo
    {
        return $this->morphTo();
    }
}
