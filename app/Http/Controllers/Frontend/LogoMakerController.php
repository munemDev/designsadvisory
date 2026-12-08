<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\LogoMaker\PreferencesRequest;
use App\Http\Requests\LogoMaker\StartRequest;
use App\Models\Industry;
use App\Models\LogoCategory;
use App\Models\LogoFavorite;
use App\Models\Order;
use App\Models\PackageCategory;
use App\Models\SavedLogoDesign;
use App\Services\LogoMaker\ConceptGenerator;
use App\Services\LogoMaker\DesignConfig;
use App\Services\LogoMaker\EngineAssets;
use App\Services\LogoMaker\LogoRenderer;
use App\Services\LogoMaker\MockupComposer;
use App\Support\GuestToken;
use App\Support\MakerOptions;
use App\Support\Seo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Online logo maker: business info → preferences → concepts → editor → mockups → package.
 * The wizard state (business + preferences) lives in the session; saved designs live in the DB,
 * owned by the user or by the guest token. Final downloads are authorised by SavedLogoDesignPolicy.
 */
class LogoMakerController extends Controller
{
    public function __construct(
        private ConceptGenerator $generator,
        private LogoRenderer $renderer,
        private DesignConfig $schema,
    ) {}

    // ------------------------------------------------------------ Stage 1: business info
    public function start(Request $request): View
    {
        Seo::set(['title' => 'Free Online Logo Maker — Start With Your Business Name', 'description' => 'Enter your business name and industry to generate editable logo concepts built from real fonts, icons and colour palettes.',
            'breadcrumbs' => [['Home', route('home')], ['Logo maker']]]);
        $state = session('maker.business', []);

        return view('logo-maker.start', [
            'industries' => Industry::orderBy('name')->get(['name', 'slug']),
            'name' => Str::limit((string) $request->query('name', $state['name'] ?? ''), 60, ''),
            'state' => $state,
            'style' => $request->query('style'),
        ]);
    }

    public function storeStart(StartRequest $request): RedirectResponse
    {
        $data = $request->validated();
        session(['maker.business' => [
            'name' => DesignConfig::text($data['name'], 60), 'slogan' => DesignConfig::text($data['slogan'] ?? '', 80),
            'industry' => $data['industry'] ?? null, 'keywords' => DesignConfig::text($data['keywords'] ?? '', 120),
        ]]);
        if (! empty($data['style'])) {
            $prefs = session('maker.prefs', []);
            $prefs['styles'] = array_values(array_unique(array_merge([$data['style']], $prefs['styles'] ?? [])));
            session(['maker.prefs' => $prefs]);
        }

        return redirect()->route('logo-maker.preferences');
    }

    // ------------------------------------------------------------ Stage 2: preferences
    public function preferences(): View|RedirectResponse
    {
        if (! session('maker.business')) {
            return redirect()->route('logo-maker.start');
        }
        Seo::set(['title' => 'Logo Preferences', 'noindex' => true]);

        return view('logo-maker.preferences', [
            'business' => session('maker.business'),
            'prefs' => session('maker.prefs', []),
            'styles' => LogoCategory::active()->get(),
            'icons' => MakerOptions::ICONS, 'personality' => MakerOptions::PERSONALITY,
            'colors' => MakerOptions::COLORS, 'fonts' => MakerOptions::FONTS,
        ]);
    }

    public function storePreferences(PreferencesRequest $request): RedirectResponse
    {
        if (! session('maker.business')) {
            return redirect()->route('logo-maker.start');
        }
        $prefs = $request->boolean('skip') ? [] : collect($request->validated())->map(fn ($v) => array_values((array) $v))->all();
        session(['maker.prefs' => $prefs]);

        return redirect()->route('logo-maker.concepts');
    }

    // ------------------------------------------------------------ Stage 3: concepts
    public function concepts(Request $request): View|RedirectResponse
    {
        if (! session('maker.business')) {
            return redirect()->route('logo-maker.start');
        }
        Seo::set(['title' => 'Your Logo Concepts', 'noindex' => true]);
        $filters = $this->filters($request);
        $concepts = $this->generator->generate(session('maker.business'), session('maker.prefs', []), $filters, 0);

        return view('logo-maker.concepts', [
            'business' => session('maker.business'),
            'prefs' => session('maker.prefs', []),
            'filters' => $filters,
            'concepts' => $this->present($concepts),
            'favorites' => $this->favoriteQuery()->latest()->limit(48)->get(),
            'layouts' => MakerOptions::LAYOUTS, 'colors' => MakerOptions::COLORS,
            'maxPages' => ConceptGenerator::MAX_PAGES,
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        abort_unless(session('maker.business'), 409, 'Start the logo maker first.');
        $page = max(0, min(ConceptGenerator::MAX_PAGES - 1, (int) $request->query('page', 0)));
        $concepts = $this->present($this->generator->generate(session('maker.business'), session('maker.prefs', []), $this->filters($request), $page));
        $html = collect($concepts)->map(fn ($c) => view('logo-maker.partials.concept', ['c' => $c])->render())->implode('');

        return response()->json(['html' => $html, 'next' => $page + 1 < ConceptGenerator::MAX_PAGES ? $page + 1 : null]);
    }

    public function toggleFavorite(Request $request): JsonResponse
    {
        $data = $request->validate(['key' => ['required', 'string', 'max:64', 'alpha_num'], 'config' => ['required', 'json', 'max:20000']]);
        $existing = $this->favoriteQuery()->where('concept_key', $data['key'])->first();
        if ($existing) {
            $existing->delete();

            return response()->json(['favorited' => false]);
        }
        abort_if($this->favoriteQuery()->count() >= 100, 422, 'You can keep up to 100 favourites.');
        $config = $this->schema->normalize((array) json_decode($data['config'], true));
        LogoFavorite::create(['concept_key' => $data['key'], 'config' => $config] + $this->owner());

        return response()->json(['favorited' => true]);
    }

    /** Save a concept (or the current editor state) as a design and open it in the editor. */
    public function save(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['config' => ['required', 'json', 'max:20000']]);
        $config = $this->schema->normalize((array) json_decode($data['config'], true));
        $business = session('maker.business', []);
        $industry = ! empty($business['industry']) ? Industry::where('slug', $business['industry'])->value('id') : null;

        $design = SavedLogoDesign::create([
            'business_name' => $config['name']['text'], 'slogan' => $config['slogan']['text'] ?: null,
            'industry_id' => $industry, 'preferences' => session('maker.prefs', []), 'config' => $config, 'status' => 'draft',
        ] + $this->owner());

        $url = route('logo-maker.editor', $design);

        return $request->expectsJson() ? response()->json(['url' => $url, 'uuid' => $design->uuid], 201) : redirect($url);
    }

    // ------------------------------------------------------------ Stage 4: editor
    public function editor(SavedLogoDesign $design, EngineAssets $assets): View
    {
        $this->authorize('view', $design);
        Seo::set(['title' => 'Edit your logo — '.$design->business_name, 'noindex' => true]);

        return view('logo-maker.editor', [
            'design' => $design,
            'engine' => $assets->forClient(),
            'svg' => $this->renderer->render($design->config),
            'canEdit' => Gate::allows('update', $design),
        ]);
    }

    public function update(Request $request, SavedLogoDesign $design): JsonResponse
    {
        $this->authorize('update', $design);
        $data = $request->validate(['config' => ['required', 'json', 'max:20000']]);
        $config = $this->schema->normalize((array) json_decode($data['config'], true));
        $design->update(['config' => $config, 'business_name' => $config['name']['text'], 'slogan' => $config['slogan']['text'] ?: null]);

        return response()->json(['saved' => true, 'saved_at' => $design->updated_at->toIso8601String()]);
    }

    // ------------------------------------------------------------ Stage 5: mockups
    public function mockups(SavedLogoDesign $design, MockupComposer $mockups): View
    {
        $this->authorize('view', $design);
        Seo::set(['title' => 'Preview your logo — '.$design->business_name, 'noindex' => true]);
        $scenes = collect(MockupComposer::SCENES)->mapWithKeys(fn ($label, $key) => [$key => ['label' => $label, 'svg' => $mockups->scene($key, $design->config)]]);

        return view('logo-maker.mockups', ['design' => $design, 'scenes' => $scenes, 'svg' => $this->renderer->render($design->config)]);
    }

    // ------------------------------------------------------------ Stage 6: package
    public function packages(SavedLogoDesign $design): View
    {
        $this->authorize('view', $design);
        Seo::set(['title' => 'Choose a package for your logo', 'noindex' => true]);
        $category = PackageCategory::active()->where('slug', 'logo-packages')->with(['activePackages' => fn ($q) => $q->with('features')])->first();

        return view('logo-maker.packages', [
            'design' => $design,
            'svg' => $this->renderer->render($design->config),
            'packages' => $category?->activePackages ?? collect(),
            'unlocked' => $design->unlockedFormats(),
            'paidOrder' => $design->orders()->where('payment_status', 'paid')->latest()->first(),
            'pendingOrder' => $design->orders()->whereIn('payment_status', ['unpaid', 'pending'])->latest()->first(),
        ]);
    }

    /** Watermarked, font-embedded preview for <img> use (dashboards, emails). Never a deliverable. */
    public function preview(SavedLogoDesign $design): Response
    {
        $this->authorize('view', $design);
        $svg = $this->renderer->render($design->config, true);
        if (! $design->unlockedFormats()) {
            $mark = '<g opacity=".14" font-family="sans-serif" font-size="22" font-weight="700" fill="#000" transform="rotate(-24 300 200)">';
            for ($y = -200; $y < 640; $y += 90) {
                for ($x = -300; $x < 900; $x += 230) {
                    $mark .= '<text x="'.$x.'" y="'.$y.'">PREVIEW</text>';
                }
            }
            $svg = str_replace('</svg>', $mark.'</g></svg>', $svg);
        }

        return response($svg, 200, ['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** Final files — only for owners with a PAID order whose package grants the format. */
    public function download(SavedLogoDesign $design, string $format): Response|View
    {
        $this->authorize('download', [$design, $format]);
        $filename = Str::slug($design->business_name ?: 'logo').'-logo';
        $svg = $this->renderer->render($design->config, true);

        if ($format === 'svg') {
            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => 'attachment; filename="'.$filename.'.svg"',
                'Cache-Control' => 'private, no-store',
            ]);
        }

        // PNG: rasterised in the browser from the authorised SVG at the width the package grants
        // (PHP's GD cannot rasterise SVG text/paths). See docs/IMPLEMENTATION-PLAN.md → Downloads.
        $width = $design->orders()->where('payment_status', 'paid')->with('items')->get()
            ->flatMap(fn (Order $o) => $o->items->pluck('snapshot.png_width'))->filter()->max() ?: 800;

        return view('logo-maker.download-png', ['design' => $design, 'svg' => $svg, 'width' => (int) $width, 'filename' => $filename.'.png']);
    }

    /** @font-face rules for every logo font (used by inline SVG concepts and mockups). */
    public function fontsCss(EngineAssets $assets): Response
    {
        $css = collect($assets->fonts())->map(fn ($f) => "@font-face{font-family:'LF-{$f['slug']}';src:url('".asset('assets/fonts/logo/'.$f['file'])."') format('woff2');font-display:block}")->implode("\n");

        return response($css, 200, ['Content-Type' => 'text/css; charset=utf-8', 'Cache-Control' => 'public, max-age=86400']);
    }

    // ------------------------------------------------------------ helpers
    private function filters(Request $request): array
    {
        $v = validator($request->query(), [
            'layout' => ['nullable', Rule::in(array_keys(MakerOptions::LAYOUTS))],
            'color' => ['nullable', Rule::in(array_keys(MakerOptions::COLORS))],
        ]);

        return $v->fails() ? [] : array_filter($v->validated());
    }

    private function present(array $concepts): array
    {
        $favKeys = $this->favoriteQuery()->pluck('concept_key')->flip();

        return array_map(fn ($c) => $c + ['svg' => $this->renderer->render($c['config']), 'favorite' => $favKeys->has($c['key'])], $concepts);
    }

    private function owner(): array
    {
        return auth()->check() ? ['user_id' => auth()->id(), 'guest_token' => null] : ['user_id' => null, 'guest_token' => GuestToken::get()];
    }

    private function favoriteQuery()
    {
        if (auth()->check()) {
            return LogoFavorite::where('user_id', auth()->id());
        }
        $token = GuestToken::peek();

        return LogoFavorite::where('guest_token', $token ?? '__none__')->whereNull('user_id');
    }
}
