<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attraction extends Model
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
        'opening_hours',
        'entry_fee',
        'entry_fee_currency',
        'image',
        'gallery',
        'status',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'opening_hours' => 'array',
            'gallery' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'entry_fee' => 'decimal:2',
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
