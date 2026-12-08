<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PortfolioItem extends Model
{
    protected $fillable = [
        'portfolio_category_id', 'industry_id', 'title', 'slug', 'client', 'summary', 'media_type', 'image_path',
        'video_url', 'alt', 'gallery', 'tags', 'is_featured', 'is_placeholder', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['gallery' => 'array', 'tags' => 'array', 'is_featured' => 'boolean', 'is_placeholder' => 'boolean', 'is_published' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function imageUrl(): string
    {
        return Str::startsWith($this->image_path, ['http://', 'https://'])
            ? $this->image_path
            : (Str::startsWith($this->image_path, 'storage/') ? asset($this->image_path) : asset($this->image_path));
    }
}
