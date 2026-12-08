<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = ['pending', 'in_progress', 'delivered', 'completed', 'cancelled'];

    public const PAYMENT_STATUSES = ['unpaid', 'pending', 'paid', 'failed', 'refunded'];

    protected $fillable = [
        'reference', 'uuid', 'user_id', 'customer_name', 'customer_email', 'customer_phone', 'country', 'company',
        'saved_logo_design_id', 'brief_id', 'designer_id', 'status', 'payment_status', 'currency', 'subtotal_cents',
        'discount_cents', 'tax_cents', 'total_cents', 'discount_code', 'notes', 'admin_notes', 'idempotency_key',
        'tracking', 'terms_accepted_at', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['tracking' => 'array', 'terms_accepted_at' => 'datetime', 'paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $o) {
            $o->uuid ??= (string) Str::uuid();
            $o->reference ??= static::newReference();
        });
    }

    public static function newReference(): string
    {
        do {
            $ref = 'DA-'.now()->format('y').'-'.strtoupper(Str::random(6));
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function assets(): HasMany
    {
        return $this->hasMany(DownloadableAsset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(SavedLogoDesign::class, 'saved_logo_design_id');
    }

    public function brief(): BelongsTo
    {
        return $this->belongsTo(Brief::class);
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(Designer::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function total(): string
    {
        return Money::format($this->total_cents, $this->currency);
    }

    public function packageItem(): ?OrderItem
    {
        return $this->items->firstWhere('item_type', 'package');
    }
}
