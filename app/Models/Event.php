<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, HasImageUrl, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'county_id',
        'category_id',
        'description',
        'content',
        'venue',
        'address',
        'latitude',
        'longitude',
        'starts_at',
        'ends_at',
        'is_free',
        'ticket_price',
        'ticket_url',
        'organizer',
        'organizer_phone',
        'organizer_email',
        'image',
        'gallery',
        'is_featured',
        'is_recurring',
        'recurrence_rule',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'ticket_price' => 'decimal:2',
            'is_free' => 'boolean',
            'is_featured' => 'boolean',
            'is_recurring' => 'boolean',
        ];
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
