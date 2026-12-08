<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Brief extends Model
{
    protected $fillable = [
        'uuid', 'user_id', 'guest_token', 'business_name', 'status', 'current_step', 'furthest_step', 'skipped_at_step',
        'package_id', 'contact_name', 'contact_email', 'contact_phone', 'country', 'tracking', 'submitted_at',
    ];

    protected function casts(): array
    {
        return ['tracking' => 'array', 'submitted_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(fn (self $b) => $b->uuid ??= (string) Str::uuid());
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function answers(): HasMany
    {
        return $this->hasMany(BriefAnswer::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(BriefAttachment::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return array<string, mixed> field => value */
    public function answerMap(): array
    {
        return $this->answers->mapWithKeys(fn (BriefAnswer $a) => [$a->field => $a->value])->all();
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'info_requested'], true);
    }
}
