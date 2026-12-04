<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name_bn', 'slug', 'distance_km', 'fee', 'quota', 'is_active', 'sort_order'])]
class RaceCategory extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'fee' => 'integer',
            'quota' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getDistanceLabelAttribute(): string
    {
        return rtrim(rtrim(number_format((float) $this->distance_km, 2, '.', ''), '0'), '.').' কিমি';
    }
}
