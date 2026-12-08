<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Applies the company's published rate card (database/seeders/data/pricing-rate-card.json,
 * taken from the owner's own pricing page) to the existing package rows.
 *
 * Safe to re-run: packages are matched by their existing slugs and updated in place, so
 * orders that reference them keep working. Packages and categories that are not on the
 * rate card are deactivated, never deleted.
 */
class PricingRateCardSeeder extends Seeder
{
    /** Rate-card category slug => [package category slug, existing package slugs in tier order]. */
    private const MAP = [
        'logo-design' => ['logo-packages', ['bronze-logo', 'silver-logo', 'gold-logo', 'platinum-logo']],
        '3-in-1-combo' => ['bundles-3-in-1', ['basic-bundle-3-in-1', 'pro-bundle-3-in-1', 'corporate-bundle-3-in-1', 'ultimate-bundle-3-in-1']],
        'premium-logo' => ['promotional-packages', ['award-winning-package']],
        'art-directors-plan' => ['art-directors-plan', ['extensive-premium-package']],
        'branding' => ['branding-kits', ['basic-branding-kit', 'startup-branding-kit', 'pro-branding-kit', 'corporate-branding-kit']],
        'web-design' => ['website-packages', ['static-website', 'dynamic-website', 'ecommerce-website', 'portal-website']],
        'video-animation' => ['video-animation-packages', ['bronze-animated-video', 'silver-animated-video', 'gold-animated-video', 'platinum-animated-video']],
        'logo-animation' => ['animated-logo-packages', ['bronze-animated-logo', 'silver-animated-logo', 'gold-animated-logo', 'platinum-animated-logo']],
    ];

    public function run(): void
    {
        $card = json_decode(file_get_contents(database_path('seeders/data/pricing-rate-card.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($card) {
            $keepCategories = [];
            $keepPackages = [];

            foreach ($card['categories'] as $order => $c) {
                [$catSlug, $pkgSlugs] = self::MAP[$c['slug']];
                $category = PackageCategory::where('slug', $catSlug)->first();
                if (! $category) {
                    // Only the Art Director's Plan tab is new; it sits beside Premium Logo.
                    $category = PackageCategory::create(['slug' => $catSlug, 'name' => $c['tab'], 'kind' => 'promo', 'show_on_home' => false]);
                    $category->service_id = PackageCategory::where('slug', 'promotional-packages')->value('service_id');
                }
                $category->fill([
                    'name' => $c['tab'], 'description' => $c['title'], 'tagline' => $c['lead'] ?? null,
                    'is_active' => true, 'sort_order' => $order + 1,
                ])->save();
                $keepCategories[] = $category->id;

                foreach ($c['plans'] as $i => $plan) {
                    $package = Package::where('slug', $pkgSlugs[$i])->firstOrFail();
                    $meta = $package->meta ?? [];
                    $meta['list_features'] = true; // show the feature list (not bundle parts) on cards
                    if (! empty($plan['guarantees'])) {
                        $meta['guarantees'] = $plan['guarantees'];
                    }
                    if (! empty($plan['tagline'])) {
                        $meta['tagline'] = $plan['tagline'];
                    }
                    unset($meta['quote_required']);

                    $package->fill([
                        'package_category_id' => $category->id,
                        'name' => $plan['name'],
                        'tagline' => $plan['sub'] ?? null,
                        'price_cents' => $plan['price'] * 100,
                        'compare_at_cents' => null,
                        'price_is_starting' => false,
                        'is_featured' => ! empty($plan['recommended']),
                        'badge' => $plan['badge'] ?? (! empty($plan['recommended']) ? 'Recommended' : null),
                        'meta' => $meta,
                        'is_active' => true,
                        // These prices are the owner's published rate card, not audit estimates.
                        'needs_price_approval' => false,
                        'sort_order' => $i + 1,
                    ])->save();

                    $package->features()->delete();
                    foreach (array_values(array_unique($plan['features'])) as $j => $label) {
                        $package->features()->create(['label' => $label, 'sort_order' => $j, 'is_highlight' => $j < 3]);
                    }
                    $keepPackages[] = $package->id;
                }
            }

            PackageCategory::whereNotIn('id', $keepCategories)->update(['is_active' => false]);
            Package::whereNotIn('id', $keepPackages)->update(['is_active' => false]);
        });
    }
}
