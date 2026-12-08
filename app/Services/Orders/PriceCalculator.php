<?php

namespace App\Services\Orders;

use App\Models\Package;
use App\Models\PackageAddon;
use App\Support\Brand;
use Illuminate\Support\Collection;

/**
 * Server-side pricing. The browser never supplies amounts: totals are always derived from the
 * package and add-on rows in the database at the moment of checkout.
 */
class PriceCalculator
{
    /**
     * @param  array<int, string>  $addonSlugs
     * @return array{package: Package, addons: Collection, subtotal: int, discount: int, tax: int, total: int, currency: string, tax_rate_bps: int}
     */
    public function quote(Package $package, array $addonSlugs = []): array
    {
        $addons = $this->addons($addonSlugs);
        $subtotal = $package->price_cents + (int) $addons->sum('price_cents');
        $discount = 0; // discount codes are not offered (no audited promotion terms) — see docs/FEATURE-PARITY.md
        $rate = max(0, (int) Brand::get('tax_rate_bps', config('brand.tax_rate_bps', 0)));
        $tax = (int) round(($subtotal - $discount) * $rate / 10000);

        return [
            'package' => $package, 'addons' => $addons, 'subtotal' => $subtotal, 'discount' => $discount, 'tax' => $tax,
            'total' => $subtotal - $discount + $tax, 'currency' => (string) config('brand.currency', 'USD'), 'tax_rate_bps' => $rate,
        ];
    }

    /** Only active add-ons with a confirmed (non-zero) price can be bought. */
    public function addons(array $slugs = []): Collection
    {
        $q = PackageAddon::where('is_active', true)->where('price_cents', '>', 0)->orderBy('sort_order');

        return $slugs === [] ? collect() : $q->whereIn('slug', array_unique($slugs))->get();
    }

    public function availableAddons(): Collection
    {
        return PackageAddon::where('is_active', true)->where('price_cents', '>', 0)->orderBy('sort_order')->get();
    }
}
