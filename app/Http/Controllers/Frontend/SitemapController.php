<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PortfolioItem;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect(['home', 'about', 'how-it-works', 'logo-types', 'reviews', 'faqs', 'contact', 'select-package', 'pricing', 'portfolio.index', 'designers.index', 'logo-maker.start', 'brief.landing',
            'services.logo-design', 'services.website', 'services.branding', 'services.logo-animation'])->map(fn ($r) => ['loc' => route($r), 'lastmod' => null]);
        $urls = $urls->merge(Service::active()->whereNull('route_name')->get()->map(fn ($s) => ['loc' => route('services.show', $s), 'lastmod' => $s->updated_at]));
        $urls = $urls->merge(Page::where('is_published', true)->get()->map(fn ($p) => ['loc' => url('/'.$p->slug), 'lastmod' => $p->updated_at]));
        $urls = $urls->merge(PortfolioItem::published()->where('is_placeholder', false)->get()->map(fn ($i) => ['loc' => route('portfolio.show', $i), 'lastmod' => $i->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '').'</url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    /** Staging/non-indexed environments disallow everything (config brand.indexing). */
    public function robots(): Response
    {
        $body = config('brand.indexing')
            ? "User-agent: *\nDisallow: /admin\nDisallow: /account\nDisallow: /checkout\nDisallow: /brief/\nDisallow: /logo-maker/editor\nDisallow: /logo-maker/designs\nSitemap: ".route('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}
