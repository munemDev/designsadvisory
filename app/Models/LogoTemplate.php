<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LogoTemplate extends Model
{
    protected $fillable = ['name', 'slug', 'layout', 'defaults', 'styles', 'is_active'];

    protected function casts(): array
    {
        return ['defaults' => 'array', 'styles' => 'array', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}
