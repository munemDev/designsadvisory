<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['name', 'slug', 'layout', 'tagline', 'summary', 'icon', 'content', 'route_name', 'is_active', 'show_in_nav', 'sort_order'];

    protected function casts(): array
    {
        return ['content' => 'array', 'is_active' => 'boolean', 'show_in_nav' => 'boolean'];
    }

    public function packageCategories(): HasMany
    {
        return $this->hasMany(PackageCategory::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    public function url(): string
    {
        return $this->route_name && \Route::has($this->route_name)
            ? route($this->route_name)
            : route('services.show', $this->slug);
    }
}
