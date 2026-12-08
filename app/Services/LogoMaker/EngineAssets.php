<?php

namespace App\Services\LogoMaker;

use App\Models\ColorPalette;
use App\Models\LogoFont;
use App\Models\LogoSymbol;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/** Read-only, cached view of symbols, fonts and palettes used by the generator and renderers. */
class EngineAssets
{
    private ?array $data = null;

    public const CACHE_KEY = 'logo-engine.assets.v1';

    public function load(): array
    {
        return $this->data ??= Cache::remember(self::CACHE_KEY, 3600, function () {
            return [
                'symbols' => LogoSymbol::active()->get(['slug', 'name', 'kind', 'svg', 'tags', 'industries', 'styles'])
                    ->keyBy('slug')->map(fn ($s) => $s->only(['slug', 'name', 'kind', 'svg', 'tags', 'industries', 'styles']))->all(),
                'fonts' => LogoFont::active()->get()->keyBy('slug')->map(fn (LogoFont $f) => [
                    'slug' => $f->slug, 'name' => $f->name, 'family' => $f->family, 'weight' => $f->weight,
                    'category' => $f->category, 'personalities' => $f->personalities ?? [], 'file' => $f->file,
                    'metrics' => $f->metrics ?? ['adv' => [], 'cap' => 700, 'avg' => 550],
                ])->all(),
                'palettes' => ColorPalette::active()->get()->keyBy('slug')->map(fn (ColorPalette $p) => [
                    'slug' => $p->slug, 'name' => $p->name, 'family' => $p->family, 'colors' => $p->colors, 'personalities' => $p->personalities ?? [],
                ])->all(),
            ];
        });
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function symbols(): array
    {
        return $this->load()['symbols'];
    }

    public function fonts(): array
    {
        return $this->load()['fonts'];
    }

    public function palettes(): array
    {
        return $this->load()['palettes'];
    }

    public function symbol(?string $slug): ?array
    {
        return $slug ? ($this->symbols()[$slug] ?? null) : null;
    }

    public function font(?string $slug): array
    {
        $fonts = $this->fonts();

        return $fonts[$slug] ?? reset($fonts) ?: ['slug' => 'fallback', 'family' => 'sans-serif', 'metrics' => ['adv' => [], 'cap' => 700, 'avg' => 550], 'file' => null];
    }

    /** Payload for the browser renderer (editor). */
    public function forClient(): array
    {
        $d = $this->load();

        return [
            'symbols' => collect($d['symbols'])->map(fn ($s) => Collection::make($s)->only(['slug', 'name', 'kind', 'svg', 'tags'])->all())->values()->all(),
            'fonts' => collect($d['fonts'])->map(fn ($f) => [
                'slug' => $f['slug'], 'name' => $f['name'], 'family' => $f['family'], 'weight' => $f['weight'],
                'category' => $f['category'], 'url' => asset('assets/fonts/logo/'.$f['file']), 'metrics' => $f['metrics'],
            ])->values()->all(),
            'palettes' => array_values($d['palettes']),
        ];
    }
}
