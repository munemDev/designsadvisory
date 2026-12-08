<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Captures campaign parameters on landing (middleware) and returns them for persistence. */
final class Tracking
{
    public const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'ttclid', 'msclkid'];

    public static function capture(Request $request): void
    {
        $found = array_filter($request->only(self::KEYS), fn ($v) => is_string($v) && $v !== '');
        if ($found) {
            $request->session()->put('tracking', array_map(fn ($v) => mb_substr($v, 0, 200), $found) + [
                'landing' => mb_substr($request->fullUrl(), 0, 300),
                'referrer' => mb_substr((string) $request->headers->get('referer'), 0, 300),
                'at' => now()->toIso8601String(),
            ]);
        } elseif (! $request->session()->has('tracking') && ($ref = $request->headers->get('referer')) && ! str_contains($ref, $request->getHost())) {
            $request->session()->put('tracking', ['referrer' => mb_substr($ref, 0, 300), 'landing' => mb_substr($request->fullUrl(), 0, 300)]);
        }
    }

    public static function current(): array
    {
        return session('tracking', []);
    }
}
