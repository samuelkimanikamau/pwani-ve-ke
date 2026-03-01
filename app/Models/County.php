<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class County extends Model
{
    use HasFactory, HasImageUrl, SoftDeletes;

    public function getCoatOfArmsUrlAttribute(): ?string
    {
        return self::resolveImageUrl($this->coat_of_arms);
    }

    protected $fillable = [
        'name',
        'slug',
        'county_code',
        'description',
        'capital',
        'area_sq_km',
        'population',
        'governor',
        'latitude',
        'longitude',
        'image',
        'coat_of_arms',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'area_sq_km' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_active' => 'boolean',
        ];
    }

    public function attractions(): HasMany
    {
        return $this->hasMany(Attraction::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function accommodations(): HasMany
    {
        return $this->hasMany(Accommodation::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
