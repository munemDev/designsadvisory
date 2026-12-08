<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LogoCategory extends Model
{
    protected $fillable = ['name', 'slug', 'summary', 'description', 'engine', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['engine' => 'array', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
