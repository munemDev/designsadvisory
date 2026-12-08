<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageCategory;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Services\LogoMaker\Showcase;
use App\Support\Seo;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function logoDesign(Showcase $showcase): View
    {
        return $this->landing('logo-design', 'services.logo-design', ['logo-packages', 'promotional-packages'], 'logo', ['showcase' => $showcase],
            'Custom Logo Design Services', 'Original logos drawn by professional designers from your brief — concepts, unlimited-revision tiers and full ownership.');
    }

    public function website(): View
    {
        return $this->landing('website-design', 'services.website', ['website-packages', 'bundles-3-in-1'], 'web', [],
            'Website Design & Development', 'Static, dynamic, e-commerce and portal websites designed around your brand and built to convert.');
    }

    public function branding(Showcase $showcase): View
    {
        return $this->landing('branding', 'services.branding', ['branding-kits', 'bundles-2-in-1'], 'branding', ['showcase' => $showcase],
            'Branding Kits & Brand Identity', 'Stationery, social media and brand assets designed to match your logo.');
    }

    public function logoAnimation(Showcase $showcase): View
    {
        return $this->landing('logo-animation', 'services.logo-animation', ['animated-logo-packages'], 'logo', ['showcase' => $showcase],
            'Logo Animation', 'HD logo animations for video intros, social posts and presentations.');
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);
        if ($service->route_name && $service->route_name !== 'services.show') {
            // Services with a dedicated page are reached through it (no duplicate content).
            abort(301, '', ['Location' => $service->url()]);
        }
        $content = $service->content ?? [];
        $categories = ! empty($content['package_category'])
            ? PackageCategory::active()->where('slug', $content['package_category'])->with(['activePackages' => fn ($q) => $q->with('features')])->get()
            : collect();
        Seo::set(['title' => $service->name, 'description' => $service->summary, 'breadcrumbs' => [['Home', route('home')], ['Services'], [$service->name]]]);

        return view('services.show', ['service' => $service, 'content' => $content, 'categories' => $categories]);
    }

    private function landing(string $slug, string $route, array $categorySlugs, string $portfolioCategory, array $extra, string $title, string $description): View
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        Seo::set(['title' => $title, 'description' => $description, 'breadcrumbs' => [['Home', route('home')], ['Services'], [$service->name]]]);

        $categories = PackageCategory::active()->whereIn('slug', $categorySlugs)
            ->with(['activePackages' => fn ($q) => $q->with(['features', 'bundleItems'])])->get()
            ->sortBy(fn ($c) => array_search($c->slug, $categorySlugs, true))->values();

        return view($route, $extra + [
            'service' => $service,
            'categories' => $categories,
            'work' => PortfolioItem::published()->whereHas('category', fn ($q) => $q->where('slug', $portfolioCategory))->orderByDesc('is_featured')->orderBy('sort_order')->limit(6)->get(),
            'faqs' => $this->faqsFor($slug),
        ]);
    }

    private function faqsFor(string $slug): Collection
    {
        $group = match ($slug) {
            'website-design' => 'website',
            default => 'ordering',
        };

        return Faq::published()->whereIn('group', [$group, 'general'])->limit(6)->get();
    }
}
