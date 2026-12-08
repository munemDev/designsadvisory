<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    public const GROUPS = [
        'general' => 'General',
        'logo-maker' => 'Online logo maker',
        'ordering' => 'Ordering & payment',
        'website' => 'Website design',
        'designers' => 'For designers',
    ];

    protected $fillable = ['group', 'question', 'answer', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderBy('sort_order');
    }
}
