<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LogoCategory;
use App\Models\PackageCategory;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Testimonial;
use App\Services\LogoMaker\Showcase;
use App\Support\Nav;
use App\Support\Seo;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Showcase $showcase): View
    {
        Seo::set([
            'title' => 'Online Logo Maker & Custom Logo Design',
            'description' => 'Type your business name and get editable logo concepts in seconds, or brief a professional designer. Logo, branding kit, website and logo animation packages.',
        ]);

        $priceCategories = PackageCategory::active()->where('show_on_home', true)
            ->with(['activePackages' => fn ($q) => $q->with(['features', 'bundleItems'])])->get();

        return view('pages.home', [
            'showcase' => $showcase,
            'styles' => LogoCategory::active()->get(),
            'portfolioCategories' => PortfolioCategory::active()->get(),
            'featured' => PortfolioItem::published()->where('is_featured', true)->with('category')->orderBy('sort_order')->limit(48)->get(),
            'services' => Nav::services(),
            'priceCategories' => $priceCategories,
            'videoTestimonials' => Testimonial::public()->where('type', 'video')->limit(3)->get(),
            'reviews' => Testimonial::public()->where('type', 'text')->limit(6)->get(),
        ]);
    }
}
