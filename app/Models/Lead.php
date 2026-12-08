<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'won', 'lost', 'spam'];

    protected $fillable = [
        'type', 'status', 'name', 'email', 'phone', 'country', 'service', 'package_id', 'preferred_contact',
        'message', 'source_page', 'tracking', 'user_id', 'ip_address', 'admin_notes',
    ];

    protected function casts(): array
    {
        return ['tracking' => 'array'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
