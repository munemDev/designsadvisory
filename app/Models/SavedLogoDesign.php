<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SavedLogoDesign extends Model
{
    protected $fillable = ['uuid', 'user_id', 'guest_token', 'business_name', 'slogan', 'industry_id', 'preferences', 'config', 'preview_path', 'status'];

    protected function casts(): array
    {
        return ['preferences' => 'array', 'config' => 'array'];
    }

    protected static function booted(): void
    {
        static::creating(fn (self $d) => $d->uuid ??= (string) Str::uuid());
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Formats unlocked by paid orders that include this design. */
    public function unlockedFormats(): array
    {
        $formats = [];
        $this->orders()->where('payment_status', 'paid')->with('items')->get()->each(function (Order $o) use (&$formats) {
            foreach ($o->items as $item) {
                $formats = array_merge($formats, $item->snapshot['download_formats'] ?? []);
            }
        });

        return array_values(array_unique($formats));
    }
}
