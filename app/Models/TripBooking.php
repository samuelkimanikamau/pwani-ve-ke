<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TripBooking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference',
        'trip_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'number_of_travelers',
        'preferred_start_date',
        'preferred_end_date',
        'special_requests',
        'subtotal',
        'service_fee',
        'total_amount',
        'currency',
        'status',
        'payment_method',
        'payment_reference',
        'amount_paid',
        'admin_notes',
        'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'preferred_start_date' => 'date',
            'preferred_end_date' => 'date',
            'subtotal' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TripBooking $booking) {
            if (empty($booking->reference)) {
                $booking->reference = 'DP-'.strtoupper(substr(uniqid(), -6));
            }
        });
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function getBalanceDueAttribute(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->amount_paid);
    }

    public function getIsPaidAttribute(): bool
    {
        return (float) $this->amount_paid >= (float) $this->total_amount;
    }

    public static function calculateServiceFee(float $subtotal, string $budgetTier = 'mid'): float
    {
        // Tiered commission: budget 10%, mid 12%, luxury 15%
        $rate = match ($budgetTier) {
            'budget' => 0.10,
            'luxury' => 0.15,
            default => 0.12,
        };

        return round($subtotal * $rate, 2);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'info',
            'deposit_paid' => 'warning',
            'fully_paid' => 'success',
            'completed' => 'success',
            'cancelled' => 'danger',
            'refunded' => 'gray',
            default => 'warning',
        };
    }
}
