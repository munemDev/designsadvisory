<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LogoFont extends Model
{
    protected $fillable = ['name', 'family', 'slug', 'file', 'weight', 'category', 'personalities', 'metrics', 'license', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['personalities' => 'array', 'metrics' => 'array', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    public function url(): string
    {
        return asset('assets/fonts/logo/'.$this->file);
    }

    public function absolutePath(): string
    {
        return public_path('assets/fonts/logo/'.$this->file);
    }
}
