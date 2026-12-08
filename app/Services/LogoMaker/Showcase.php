<?php

namespace App\Services\LogoMaker;

use Illuminate\Support\Facades\Cache;

/**
 * Example outputs of our own logo engine for fictional businesses, used to illustrate the
 * product on marketing pages. These are real engine renders, not client work.
 */
class Showcase
{
    private const SAMPLES = [
        'hero-a' => ['Northwind Coffee', 'Small batch roasters', 'food-beverages', ['pictorial']],
        'hero-b' => ['Atlas Freight', 'Logistics partners', 'logistics-transportation', ['modern']],
        'hero-c' => ['Lumen Dental', 'Family dentistry', 'dental', ['combination']],
        'hero-d' => ['Verde Studio', 'Landscape design', 'landscaping-yard-care', ['lettermark']],
        'hero-e' => ['Nova Labs', 'Product engineering', 'technology', ['abstract']],
        'hero-f' => ['Aurum Jewellers', 'Fine jewellery', 'cosmetics-jewelry', ['luxury']],
    ];

    private const STYLE_NAMES = [
        'wordmark' => ['Halcyon', 'consulting'], 'lettermark' => ['Brook & Mason', 'attorney-legal'], 'abstract' => ['Kinetic', 'technology'],
        'pictorial' => ['Pawsome', 'pets-animals'], 'combination' => ['Summit Peak', 'adventure-outdoor'], 'mascot' => ['Chef Basil', 'restaurant'],
        'emblem' => ['Harbor Co', 'aviation-marine'], 'minimal' => ['Linea', 'design-creative-services'], 'luxury' => ['Maison Rêve', 'cosmetics-jewelry'],
        'modern' => ['Voltix', 'internet-web'],
    ];

    public function __construct(private ConceptGenerator $generator, private LogoRenderer $renderer, private MockupComposer $mockups) {}

    public function config(string $key, int $pick = 0): array
    {
        return Cache::remember('showcase.cfg.'.$key.'.'.$pick, 86400, function () use ($key, $pick) {
            [$name, $slogan, $industry, $styles] = self::SAMPLES[$key];
            $c = $this->generator->generate(['name' => $name, 'slogan' => $slogan, 'industry' => $industry], ['styles' => $styles]);

            return $c[$pick % count($c)]['config'];
        });
    }

    public function logo(string $key, int $pick = 0): string
    {
        return $this->renderer->render($this->config($key, $pick));
    }

    /** Same sample without its background, for knock-out (single colour) display over photos. */
    public function logoTransparent(string $key, int $pick = 0): string
    {
        return $this->renderer->render(['transparent' => true] + $this->config($key, $pick));
    }

    public function scene(string $scene, string $key, int $pick = 0): string
    {
        return $this->mockups->scene($scene, $this->config($key, $pick));
    }

    /** One rendered sample per logo style. */
    public function styleSample(string $style): string
    {
        return Cache::remember('showcase.style.'.$style, 86400, function () use ($style) {
            [$name, $industry] = self::STYLE_NAMES[$style] ?? ['Your Brand', 'general'];
            $c = $this->generator->generate(['name' => $name, 'industry' => $industry], ['styles' => [$style]]);

            return $this->renderer->render($c[0]['config']);
        });
    }
}
