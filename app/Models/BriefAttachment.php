<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BriefAttachment extends Model
{
    protected $fillable = ['brief_id', 'path', 'original_name', 'mime', 'size'];
}
