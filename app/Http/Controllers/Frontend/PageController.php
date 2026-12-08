<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\LogoCategory;
use App\Models\PackageCategory;
use App\Models\Page;
use App\Models\Testimonial;
use App\Services\LogoMaker\Showcase;
use App\Support\Brand;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(Showcase $showcase): View
    {
        Seo::set(['title' => 'About Us', 'description' => 'A creative studio with a self-serve logo maker and a professional design team for logos, branding, websites and animation.',
            'breadcrumbs' => [['Home', route('home')], ['About']]]);

        return view('pages.about', ['showcase' => $showcase]);
    }

    public function howItWorks(Showcase $showcase): View
    {
        Seo::set(['title' => 'How It Works', 'description' => 'From your business name to a finished brand: how our logo maker and custom design service work, step by step.',
            'breadcrumbs' => [['Home', route('home')], ['How it works']]]);

        return view('pages.how-it-works', ['showcase' => $showcase]);
    }

    public function logoTypes(Showcase $showcase): View
    {
        Seo::set(['title' => 'Logo Types & Styles Explained', 'description' => 'Wordmarks, lettermarks, emblems, mascots and more — what each logo type is, when to use it, and examples made with our logo maker.',
            'breadcrumbs' => [['Home', route('home')], ['Logo types']]]);

        return view('pages.logo-types', ['styles' => LogoCategory::active()->get(), 'showcase' => $showcase]);
    }

    public function reviews(): View
    {
        Seo::set(['title' => 'Customer Reviews', 'breadcrumbs' => [['Home', route('home')], ['Reviews']]]);

        return view('pages.reviews', [
            'reviews' => Testimonial::public()->where('type', 'text')->paginate(12),
            'videos' => Testimonial::public()->where('type', 'video')->get(),
        ]);
    }

    public function faqs(Request $request): View
    {
        $faqs = Faq::published()->get()->groupBy('group');
        Seo::set([
            'title' => 'Frequently Asked Questions',
            'description' => 'Answers about the online logo maker, custom design, ordering, payments, files and revisions.',
            'breadcrumbs' => [['Home', route('home')], ['FAQs']],
            'schema' => [[
                '@context' => 'https://schema.org', '@type' => 'FAQPage',
                'mainEntity' => $faqs->flatten()->map(fn (Faq $f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f->answer)]])->values()->all(),
            ]],
        ]);

        return view('pages.faqs', ['groups' => Faq::GROUPS, 'faqs' => $faqs]);
    }

    public function contact(): View
    {
        Seo::set(['title' => 'Contact Us', 'description' => 'Talk to our team about a logo, brand, website or animation project.', 'breadcrumbs' => [['Home', route('home')], ['Contact']]]);

        return view('pages.contact');
    }

    /** Package selection hub (reference: selectPackages.php) — choose a service, compare tiers, continue to checkout or brief. */
    public function selectPackage(Request $request): View
    {
        Seo::set(['title' => 'Select Your Package', 'description' => 'Choose the logo, branding, website or animation package that fits your business.',
            'breadcrumbs' => [['Home', route('home')], ['Select package']]]);
        $categories = PackageCategory::active()->with(['activePackages' => fn ($q) => $q->with(['features', 'bundleItems'])])->get()->filter(fn ($c) => $c->activePackages->isNotEmpty());
        $selected = $categories->firstWhere('slug', $request->query('category')) ?? $categories->first();

        return view('pages.select-package', ['categories' => $categories, 'selected' => $selected, 'brief' => $request->query('brief')]);
    }

    public function legal(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        Seo::set(['title' => $page->title, 'breadcrumbs' => [['Home', route('home')], [$page->title]]]);
        $body = strtr((string) $page->body, [
            '{{brand}}' => e(Brand::name()), '{{email}}' => e((string) Brand::get('email')), '{{address}}' => e((string) (Brand::get('address') ?: '[Business address to be confirmed]')),
            '{{updated}}' => $page->updated_at?->format('j F Y') ?? '',
        ]);

        return view('pages.legal', ['page' => $page, 'body' => $body]);
    }
}
