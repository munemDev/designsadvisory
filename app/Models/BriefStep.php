<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BriefStep extends Model
{
    protected $fillable = ['number', 'key', 'title', 'intro', 'fields', 'is_skippable', 'is_active'];

    protected function casts(): array
    {
        return ['fields' => 'array', 'is_skippable' => 'boolean', 'is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('number');
    }
}
