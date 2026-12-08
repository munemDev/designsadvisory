<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PackageAddon extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price_cents', 'is_active', 'needs_price_approval', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'needs_price_approval' => 'boolean', 'price_cents' => 'integer'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    public function price(): string
    {
        return Money::format($this->price_cents);
    }
}
