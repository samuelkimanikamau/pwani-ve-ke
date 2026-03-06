<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Trip extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'title',
        'description',
        'preferences',
        'conversation',
        'itinerary',
        'duration_days',
        'estimated_budget',
        'session_id',
        'status',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'preferences' => 'array',
            'conversation' => 'array',
            'itinerary' => 'array',
            'estimated_budget' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Trip $trip) {
            if (empty($trip->uuid)) {
                $trip->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function items(): HasMany
    {
        return $this->hasMany(TripItem::class)->orderBy('day_number')->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(TripBooking::class);
    }

    public function itemsByDay(): \Illuminate\Support\Collection
    {
        return $this->items->groupBy('day_number');
    }
}
