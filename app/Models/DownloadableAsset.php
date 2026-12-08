<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadableAsset extends Model
{
    protected $fillable = ['order_id', 'label', 'path', 'mime', 'size', 'download_count', 'uploaded_by'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
