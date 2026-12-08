<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $fillable = ['route_key', 'title', 'description', 'og_image', 'noindex'];

    protected function casts(): array
    {
        return ['noindex' => 'boolean'];
    }
}
