<?php

namespace App\Support;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Anonymous ownership token for guests (logo designs, favourites, brief drafts).
 * Stored in the session and in a long-lived encrypted cookie so drafts survive browser restarts.
 */
final class GuestToken
{
    public const COOKIE = 'da_guest';

    public static function get(): string
    {
        $session = session();
        $token = $session->get('guest_token') ?: request()->cookie(self::COOKIE);
        if (! is_string($token) || ! preg_match('/^[A-Za-z0-9]{40}$/', $token)) {
            $token = Str::random(40);
        }
        if ($session->get('guest_token') !== $token) {
            $session->put('guest_token', $token);
        }
        Cookie::queue(self::COOKIE, $token, 60 * 24 * 90, null, null, null, true, false, 'lax');

        return $token;
    }

    public static function peek(): ?string
    {
        $t = session('guest_token') ?: request()->cookie(self::COOKIE);

        return is_string($t) && $t !== '' ? $t : null;
    }
}
