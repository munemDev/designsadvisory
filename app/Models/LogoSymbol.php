<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LogoSymbol extends Model
{
    protected $fillable = ['name', 'slug', 'kind', 'svg', 'tags', 'industries', 'styles', 'two_tone', 'is_active'];

    protected function casts(): array
    {
        return ['tags' => 'array', 'industries' => 'array', 'styles' => 'array', 'two_tone' => 'boolean', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}
