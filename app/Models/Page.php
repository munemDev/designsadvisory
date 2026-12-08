<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'template', 'body', 'blocks', 'needs_legal_review', 'is_published'];

    protected function casts(): array
    {
        return ['blocks' => 'array', 'needs_legal_review' => 'boolean', 'is_published' => 'boolean'];
    }
}
