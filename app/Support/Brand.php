<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Central brand configuration. Values come from the `settings` table (editable in Admin → Settings)
 * and fall back to config/brand.php (driven by .env) so a fresh install renders correctly.
 */
final class Brand
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $db = [];
        try {
            if (Schema::hasTable('settings')) {
                $db = Cache::rememberForever('settings.all', fn () => Setting::query()->pluck('value', 'key')->all());
            }
        } catch (Throwable) {
            $db = [];
        }
        $db = array_filter($db, fn ($v) => $v !== null && $v !== '');

        return self::$cache = array_merge(config('brand', []), $db);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    public static function flush(): void
    {
        self::$cache = null;
        Cache::forget('settings.all');
    }

    public static function name(): string
    {
        return (string) self::get('name', 'Designs Advisory');
    }

    public static function socials(): array
    {
        $out = [];
        foreach (['instagram', 'facebook', 'linkedin', 'x', 'youtube', 'pinterest', 'behance', 'dribbble'] as $net) {
            if ($url = self::get('social_'.$net)) {
                $out[$net] = $url;
            }
        }

        return $out;
    }

    public static function phoneHref(): ?string
    {
        $p = self::get('phone');

        return $p ? 'tel:'.preg_replace('/[^0-9+]/', '', $p) : null;
    }
}
