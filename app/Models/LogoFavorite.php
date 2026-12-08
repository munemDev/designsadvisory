<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogoFavorite extends Model
{
    protected $fillable = ['user_id', 'guest_token', 'concept_key', 'config'];

    protected function casts(): array
    {
        return ['config' => 'array'];
    }
}
