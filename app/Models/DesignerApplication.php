<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignerApplication extends Model
{
    public const SPECIALTIES = [
        'logo' => 'Logo design', 'branding' => 'Brand identity', 'web' => 'Web / UI design', 'illustration' => 'Illustration',
        'motion' => 'Motion & logo animation', 'print' => 'Print & stationery', 'social' => 'Social media design', 'packaging' => 'Packaging',
    ];

    public const EXPERIENCE = ['0-1' => 'Less than 1 year', '1-3' => '1–3 years', '3-5' => '3–5 years', '5-10' => '5–10 years', '10+' => '10+ years'];

    protected $fillable = [
        'full_name', 'email', 'phone', 'country', 'experience', 'specialties', 'portfolio_url', 'introduction', 'files',
        'status', 'admin_notes', 'reviewed_by', 'reviewed_at', 'user_id', 'terms_accepted_at',
    ];

    protected function casts(): array
    {
        return ['specialties' => 'array', 'files' => 'array', 'reviewed_at' => 'datetime', 'terms_accepted_at' => 'datetime'];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
