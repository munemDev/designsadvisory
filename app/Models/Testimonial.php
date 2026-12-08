<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'type', 'author_name', 'author_title', 'company', 'quote', 'rating', 'source', 'source_url', 'video_url',
        'poster_path', 'photo_path', 'is_verified', 'permission_on_file', 'is_placeholder', 'is_published', 'reviewed_at', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean', 'permission_on_file' => 'boolean', 'is_placeholder' => 'boolean',
            'is_published' => 'boolean', 'reviewed_at' => 'date',
        ];
    }

    /** Public = published AND (verified with permission, or an explicitly flagged non-production placeholder). */
    public function scopePublic(Builder $q): Builder
    {
        $q->where('is_published', true);
        if (app()->isProduction()) {
            $q->where('is_placeholder', false)->where('is_verified', true)->where('permission_on_file', true);
        }

        return $q->orderBy('sort_order');
    }

    public function youtubeId(): ?string
    {
        if (! $this->video_url) {
            return null;
        }
        preg_match('~(?:youtu\.be/|youtube\.com/(?:embed/|watch\?v=|shorts/))([A-Za-z0-9_-]{11})~', $this->video_url, $m);

        return $m[1] ?? null;
    }
}
