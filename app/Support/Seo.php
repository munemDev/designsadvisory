<?php

namespace App\Support;

use App\Models\SeoMetadata;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Per-request SEO state. Views call Seo::set(); the layout renders it. Admin overrides via seo_metadata. */
final class Seo
{
    private static array $data = [];

    public static function set(array $data): void
    {
        self::$data = array_merge(self::$data, array_filter($data, fn ($v) => $v !== null));
    }

    public static function resolve(): array
    {
        $routeName = Route::currentRouteName();
        $override = null;
        try {
            if ($routeName && Schema::hasTable('seo_metadata')) {
                $override = SeoMetadata::where('route_key', $routeName)->first();
            }
        } catch (Throwable) {
        }
        $brand = Brand::name();
        $title = $override?->title ?: (self::$data['title'] ?? null);
        $fullTitle = $title ? $title.' | '.$brand : $brand.' — '.Brand::get('tagline');
        $indexable = config('brand.indexing') && ! ($override?->noindex) && ! (self::$data['noindex'] ?? false);

        return [
            'title' => $fullTitle,
            'description' => $override?->description ?: (self::$data['description'] ?? Brand::get('seo_description')),
            'canonical' => self::$data['canonical'] ?? url()->current(),
            'image' => $override?->og_image ?: (self::$data['image'] ?? asset(Brand::get('og_image', 'assets/images/og-default.png'))),
            'robots' => $indexable ? 'index,follow' : 'noindex,nofollow',
            'type' => self::$data['type'] ?? 'website',
            'schema' => self::$data['schema'] ?? [],
            'breadcrumbs' => self::$data['breadcrumbs'] ?? [],
        ];
    }

    public static function reset(): void
    {
        self::$data = [];
    }
}
