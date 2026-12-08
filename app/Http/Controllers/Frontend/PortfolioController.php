<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Support\Seo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        Seo::set(['title' => 'Portfolio — Logos, Branding & Websites', 'description' => 'Browse logo design, branding, website and social media work by category and industry.',
            'breadcrumbs' => [['Home', route('home')], ['Portfolio']]]);
        $items = $this->query($request);

        return view('portfolio.index', [
            'categories' => PortfolioCategory::active()->withCount(['items' => fn ($q) => $q->where('is_published', true)])->get(),
            'industries' => Industry::whereHas('portfolioItems', fn ($q) => $q->where('is_published', true))->orderBy('name')->get(),
            'items' => $items,
            'category' => $request->query('category'),
            'industry' => $request->query('industry'),
        ]);
    }

    /** JSON feed for filtering + "Load more" without page reloads. */
    public function feed(Request $request): JsonResponse
    {
        $items = $this->query($request);

        return response()->json([
            'html' => $items->getCollection()->map(fn ($i) => view('partials.portfolio-card', ['item' => $i])->render())->implode(''),
            'next' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            'has_more' => $items->hasMorePages(),
            'total' => $items->total(),
        ]);
    }

    public function show(PortfolioItem $item): View
    {
        abort_unless($item->is_published, 404);
        $item->load(['category', 'industry']);
        Seo::set(['title' => $item->title.' — '.$item->category->name, 'description' => $item->summary, 'image' => $item->imageUrl(),
            'breadcrumbs' => [['Home', route('home')], ['Portfolio', route('portfolio.index')], [$item->title]]]);

        return view('portfolio.show', [
            'item' => $item,
            'related' => PortfolioItem::published()->where('portfolio_category_id', $item->portfolio_category_id)->whereKeyNot($item->id)->inRandomOrder()->limit(3)->get(),
        ]);
    }

    private function query(Request $request): LengthAwarePaginator
    {
        $q = PortfolioItem::published()->with('category')->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
        if ($cat = $request->query('category')) {
            $q->whereHas('category', fn ($c) => $c->where('slug', (string) $cat));
        }
        if ($ind = $request->query('industry')) {
            $q->whereHas('industry', fn ($c) => $c->where('slug', (string) $ind));
        }

        return $q->paginate(self::PER_PAGE)->withQueryString();
    }
}
