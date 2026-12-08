<?php

namespace App\Services\LogoMaker;

/**
 * Template-based concept generator.
 *
 * Combines locally stored symbols, OFL fonts, palettes and layout recipes into editable design
 * configs. Ranking uses the customer's industry, keywords and preferences. Output is deterministic
 * per (input, filters, page) so "Load more" and favourites are stable. No external/AI services.
 */
class ConceptGenerator
{
    public const PER_PAGE = 12;

    public const MAX_PAGES = 10;

    /** logo style slug => layout recipes [layout, symbol kind] */
    private const STYLE_RECIPES = [
        'wordmark' => [['wordmark', 'none']],
        'lettermark' => [['stacked', 'container'], ['inline', 'container']],
        'abstract' => [['stacked', 'abstract'], ['inline', 'abstract']],
        'pictorial' => [['stacked', 'icon'], ['inline', 'icon']],
        'combination' => [['inline', 'icon'], ['stacked', 'icon'], ['inline', 'abstract']],
        'mascot' => [['badge', 'icon'], ['stacked', 'icon']],
        'emblem' => [['badge', 'icon'], ['badge', 'abstract']],
        'minimal' => [['wordmark', 'none'], ['inline', 'abstract']],
        'luxury' => [['stacked', 'icon'], ['wordmark', 'none'], ['stacked', 'container']],
        'modern' => [['inline', 'abstract'], ['stacked', 'abstract'], ['inline', 'icon']],
    ];

    private const DEFAULT_RECIPES = [
        ['inline', 'icon'], ['stacked', 'icon'], ['stacked', 'container'], ['inline', 'abstract'],
        ['badge', 'icon'], ['wordmark', 'none'], ['stacked', 'abstract'], ['inline', 'container'],
    ];

    private int $state = 1;

    public function __construct(private EngineAssets $assets, private DesignConfig $schema) {}

    /**
     * @param  array{name:string, slogan?:?string, industry?:?string, keywords?:?string}  $business
     * @param  array{styles?:array, icons?:array, personality?:array, colors?:array, fonts?:array}  $prefs
     * @param  array{layout?:?string, color?:?string}  $filters
     * @return array<int, array{key:string, config:array, meta:array}>
     */
    public function generate(array $business, array $prefs, array $filters = [], int $page = 0): array
    {
        $page = max(0, min(self::MAX_PAGES - 1, $page));
        $this->seed(json_encode([$business, $prefs, $filters]).'#'.$page);

        $styles = array_values(array_intersect((array) ($prefs['styles'] ?? []), array_keys(self::STYLE_RECIPES)));
        $recipes = [];
        foreach ($styles as $s) {
            array_push($recipes, ...self::STYLE_RECIPES[$s]);
        }
        $recipes = $recipes ?: self::DEFAULT_RECIPES;
        if (! empty($filters['layout'])) {
            $recipes = array_values(array_filter($recipes, fn ($r) => $r[0] === $filters['layout']))
                ?: array_values(array_filter(self::DEFAULT_RECIPES, fn ($r) => $r[0] === $filters['layout']));
        }

        $symbolsByKind = $this->rankSymbols($business, $prefs, $styles);
        $fonts = $this->rankFonts($prefs, $styles);
        $palettes = $this->rankPalettes($prefs, $filters['color'] ?? null);
        $sans = array_values(array_filter($fonts, fn ($f) => $f['category'] === 'sans')) ?: $fonts;

        $out = [];
        $seen = [];
        $cursor = [];
        $attempts = 0;
        for ($i = 0; count($out) < self::PER_PAGE && $attempts < self::PER_PAGE * 4; $i++, $attempts++) {
            $k = $page * self::PER_PAGE + $i;
            [$layout, $kind] = $recipes[$k % count($recipes)];
            $pool = $kind === 'none' ? [] : ($symbolsByKind[$kind] ?? []);
            if ($kind !== 'none' && ! $pool) {
                $pool = $symbolsByKind['icon'] ?? [];
            }
            $cursor[$kind] = ($cursor[$kind] ?? $page * 3) + 1;
            $symbol = $pool ? $pool[($cursor[$kind] - 1) % count($pool)] : null;
            $font = $fonts[($k * 3 + $this->int(0, 3)) % count($fonts)];
            $palette = $palettes[($k + $this->int(0, 2)) % count($palettes)];
            $config = $this->buildConfig($business, $layout, $symbol, $font, $palette, $sans, $k);
            $key = substr(sha1(json_encode($config)), 0, 16);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = ['key' => $key, 'config' => $config, 'meta' => [
                'layout' => $layout, 'palette' => $palette['family'], 'font' => $font['name'], 'symbol' => $symbol['name'] ?? null,
            ]];
        }

        return $out;
    }

    private function buildConfig(array $b, string $layout, ?array $symbol, array $font, array $palette, array $sans, int $k): array
    {
        $c = $palette['colors'];
        $inverse = $k % 6 === 4; // some concepts on a dark/brand background
        $bg = $inverse ? $c['text'] : ($c['background'] ?? '#FFFFFF');
        $textColor = $inverse ? '#FFFFFF' : $c['text'];
        $name = trim($b['name']);
        $len = mb_strlen($name);

        $case = match (true) {
            in_array($font['category'], ['script'], true) => 'none',
            $font['slug'] === 'bebas-neue' || $font['slug'] === 'cinzel-semibold' => 'upper',
            default => $this->pick(['none', 'none', 'upper', 'title']),
        };
        $size = $layout === 'inline' ? 58 : 66;
        if ($len > 16) {
            $size -= 10;
        }
        $sloganFont = $font['category'] === 'script' || $font['category'] === 'display' ? $sans[$k % count($sans)]['slug'] : $this->pick([$font['slug'], $sans[$k % count($sans)]['slug']]);

        $symbolSlug = $symbol['slug'] ?? null;
        $isContainer = ($symbol['kind'] ?? null) === 'container';

        return $this->schema->normalize([
            'layout' => $symbolSlug ? $layout : 'wordmark',
            'align' => 'center',
            'bg' => $bg,
            'transparent' => false,
            'gap' => $layout === 'inline' ? 26 : 20,
            'accent' => $layout === 'wordmark' && $k % 2 === 0,
            'name' => [
                'text' => $name, 'font' => $font['slug'], 'size' => $size, 'color' => $textColor, 'case' => $case,
                'tracking' => $case === 'upper' ? $this->pick([40, 80, 120]) : 0,
            ],
            'slogan' => [
                'text' => (string) ($b['slogan'] ?? ''), 'font' => $sloganFont, 'size' => round($size * 0.3),
                'color' => $inverse ? $c['secondary'] : ($c['muted'] ?? $c['secondary']), 'case' => 'upper', 'tracking' => 220,
            ],
            'symbol' => [
                'id' => $symbolSlug,
                'color' => $isContainer ? $c['primary'] : ($inverse ? $c['primary'] : $c['primary']),
                'color2' => $c['secondary'],
                'scale' => $layout === 'badge' ? 0.8 : ($layout === 'inline' ? 0.9 : 1),
                'mono' => ['text' => DesignConfig::initials($name), 'font' => $font['slug'], 'color' => $inverse ? $c['text'] : '#FFFFFF', 'size' => mb_strlen(DesignConfig::initials($name)) > 1 ? 0.4 : 0.52],
            ],
            'badge' => ['shape' => 'ct-ring', 'color' => $inverse ? $c['secondary'] : $c['primary']],
        ]);
    }

    /** @return array<string, array<int, array>> */
    private function rankSymbols(array $b, array $prefs, array $styles): array
    {
        $industry = $b['industry'] ?? null;
        $words = array_filter(array_map('trim', preg_split('/[\s,]+/', mb_strtolower(($b['keywords'] ?? '').' '.($b['name'] ?? ''))) ?: []));
        $iconPrefs = array_map('strtolower', (array) ($prefs['icons'] ?? []));
        $scored = [];
        foreach ($this->assets->symbols() as $s) {
            $tags = $s['tags'] ?? [];
            $score = ($industry && in_array($industry, $s['industries'] ?? [], true)) ? 6 : 0;
            $score += 3 * count(array_intersect($tags, $iconPrefs));
            $score += 2 * count(array_intersect($tags, $words));
            $score += count(array_intersect($s['styles'] ?? [], $styles));
            $score += $this->float() * 2.5;
            $scored[$s['kind']][] = ['s' => $s, 'score' => $score];
        }
        $out = [];
        foreach ($scored as $kind => $list) {
            usort($list, fn ($a, $b) => $b['score'] <=> $a['score']);
            $out[$kind] = array_column(array_slice($list, 0, $kind === 'icon' ? 10 : 6), 's');
        }

        return $out;
    }

    private function rankFonts(array $prefs, array $styles): array
    {
        $cats = (array) ($prefs['fonts'] ?? []);
        $pers = (array) ($prefs['personality'] ?? []);
        if (in_array('luxury', $styles, true)) {
            $pers[] = 'luxury';
        }
        if (in_array('modern', $styles, true) || in_array('minimal', $styles, true)) {
            $pers[] = 'modern';
        }
        $fonts = array_values($this->assets->fonts());
        if ($cats && ! in_array('any', $cats, true)) {
            $filtered = array_values(array_filter($fonts, fn ($f) => in_array($f['category'], $cats, true)));
            $fonts = $filtered ?: $fonts;
        }
        $scored = array_map(fn ($f) => ['f' => $f, 's' => 2 * count(array_intersect($f['personalities'], $pers)) + $this->float() * 1.5], $fonts);
        usort($scored, fn ($a, $b) => $b['s'] <=> $a['s']);

        return array_column(array_slice($scored, 0, 8), 'f');
    }

    private function rankPalettes(array $prefs, ?string $colorFilter): array
    {
        $all = array_values($this->assets->palettes());
        $families = $colorFilter ? [$colorFilter] : (array) ($prefs['colors'] ?? []);
        $pers = (array) ($prefs['personality'] ?? []);
        $pool = $families ? array_values(array_filter($all, fn ($p) => in_array($p['family'], $families, true))) : [];
        $pool = $pool ?: $all;
        $scored = array_map(fn ($p) => ['p' => $p, 's' => 2 * count(array_intersect($p['personalities'], $pers)) + $this->float() * 2], $pool);
        usort($scored, fn ($a, $b) => $b['s'] <=> $a['s']);

        return array_column(array_slice($scored, 0, 8), 'p');
    }

    // ---- deterministic PRNG (independent of PHP's global mt_rand state)
    private function seed(string $s): void
    {
        $this->state = (crc32($s) & 0x7FFFFFFF) ?: 1;
    }

    private function float(): float
    {
        $this->state = (int) (($this->state * 1103515245 + 12345) & 0x7FFFFFFF);

        return $this->state / 0x7FFFFFFF;
    }

    private function int(int $min, int $max): int
    {
        return $min + (int) floor($this->float() * ($max - $min + 1));
    }

    private function pick(array $items): mixed
    {
        return $items[$this->int(0, count($items) - 1)];
    }
}
