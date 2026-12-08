<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = ['admin', 'manager', 'customer', 'designer'];

    public const STAFF_ROLES = ['admin', 'manager'];

    protected $fillable = ['name', 'email', 'password', 'phone', 'country', 'company'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isStaff(): bool
    {
        return in_array($this->role, self::STAFF_ROLES, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function designs(): HasMany
    {
        return $this->hasMany(SavedLogoDesign::class);
    }

    public function briefs(): HasMany
    {
        return $this->hasMany(Brief::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function designer(): HasOne
    {
        return $this->hasOne(Designer::class);
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(SupportRequest::class);
    }
}
