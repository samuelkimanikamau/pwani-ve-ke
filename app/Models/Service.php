<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'county_id',
        'category_id',
        'type',
        'description',
        'process',
        'department',
        'contact_phone',
        'contact_email',
        'url',
        'requirements',
        'fees',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'fees' => 'array',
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
