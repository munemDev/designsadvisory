<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BriefAnswer extends Model
{
    protected $fillable = ['brief_id', 'step_key', 'field', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
