<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageAddon;
use App\Models\PackageCategory;
use App\Support\Seo;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        Seo::set(['title' => 'Pricing — Logo, Branding, Website & Animation Packages', 'description' => 'Compare logo design, branding kit, website, animated logo and bundle packages. Prices confirmed at checkout.',
            'breadcrumbs' => [['Home', route('home')], ['Pricing']]]);

        return view('pricing.index', [
            'categories' => PackageCategory::active()->with(['activePackages' => fn ($q) => $q->with(['features', 'bundleItems'])])->get()->filter(fn ($c) => $c->activePackages->isNotEmpty())->values(),
            'addons' => PackageAddon::where('is_active', true)->orderBy('sort_order')->get(),
            'faqs' => Faq::published()->where('group', 'ordering')->limit(6)->get(),
        ]);
    }
}
