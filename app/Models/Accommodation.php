<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accommodation extends Model
{
    use HasFactory, HasImageUrl, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'county_id',
        'category_id',
        'description',
        'content',
        'address',
        'latitude',
        'longitude',
        'phone',
        'email',
        'website',
        'booking_url',
        'price_from',
        'price_to',
        'price_currency',
        'star_rating',
        'rooms_count',
        'amenities',
        'image',
        'gallery',
        'is_featured',
        'status',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'gallery' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'price_from' => 'decimal:2',
            'price_to' => 'decimal:2',
            'is_featured' => 'boolean',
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

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
