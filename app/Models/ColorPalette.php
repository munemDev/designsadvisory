<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ColorPalette extends Model
{
    protected $fillable = ['name', 'slug', 'family', 'colors', 'personalities', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['colors' => 'array', 'personalities' => 'array', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
