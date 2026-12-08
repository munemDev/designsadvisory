<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'package_category_id', 'name', 'slug', 'tagline', 'price_cents', 'compare_at_cents', 'price_is_starting',
        'delivery_time', 'revisions', 'is_featured', 'badge', 'meta', 'is_active', 'needs_price_approval', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean',
            'price_is_starting' => 'boolean', 'needs_price_approval' => 'boolean',
            'price_cents' => 'integer', 'compare_at_cents' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }

    public function features(): HasMany
    {
        return $this->hasMany(PackageFeature::class)->orderBy('sort_order');
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(PackageBundle::class, 'bundle_package_id')->orderBy('sort_order');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function price(): string
    {
        return Money::format($this->price_cents);
    }

    public function compareAt(): ?string
    {
        return $this->compare_at_cents ? Money::format($this->compare_at_cents) : null;
    }

    /** Download formats this package unlocks for logo-maker designs. */
    public function downloadFormats(): array
    {
        return $this->meta['download_formats'] ?? [];
    }

    public function isLogoPackage(): bool
    {
        return in_array($this->category?->slug, ['logo-packages', 'promotional-packages'], true);
    }
}
