<?php

namespace App\Services\LogoMaker;

/**
 * Logo design configuration schema (v1). All input — from the generator, the editor or an attacker —
 * passes through normalize(), which clamps numbers, validates colours and drops unknown keys.
 */
class DesignConfig
{
    public const LAYOUTS = ['stacked', 'inline', 'badge', 'wordmark'];

    public const CASES = ['none', 'upper', 'lower', 'title'];

    public const ALIGNS = ['center', 'left', 'right'];

    public function __construct(private EngineAssets $assets) {}

    public function normalize(array $in): array
    {
        $fonts = $this->assets->fonts();
        $firstFont = array_key_first($fonts);
        $font = fn ($v) => is_string($v) && isset($fonts[$v]) ? $v : $firstFont;
        $symbols = $this->assets->symbols();

        $name = (array) ($in['name'] ?? []);
        $slogan = (array) ($in['slogan'] ?? []);
        $symbol = (array) ($in['symbol'] ?? []);
        $mono = (array) ($symbol['mono'] ?? []);
        $badge = (array) ($in['badge'] ?? []);

        $symbolId = isset($symbol['id']) && is_string($symbol['id']) && isset($symbols[$symbol['id']]) ? $symbol['id'] : null;
        $layout = in_array($in['layout'] ?? null, self::LAYOUTS, true) ? $in['layout'] : 'stacked';
        if ($symbolId === null && $layout !== 'wordmark') {
            $layout = 'wordmark';
        }
        $badgeShape = isset($badge['shape'], $symbols[$badge['shape']]) && $symbols[$badge['shape']]['kind'] === 'container' ? $badge['shape'] : 'ct-ring';

        return [
            'v' => 1,
            'layout' => $layout,
            'align' => in_array($in['align'] ?? null, self::ALIGNS, true) ? $in['align'] : 'center',
            'bg' => self::color($in['bg'] ?? null, '#FFFFFF'),
            'transparent' => (bool) ($in['transparent'] ?? false),
            'gap' => self::num($in['gap'] ?? 22, 0, 120),
            'accent' => (bool) ($in['accent'] ?? false),
            'name' => [
                'text' => self::text($name['text'] ?? '', 60) ?: 'Your Brand',
                'font' => $font($name['font'] ?? null),
                'size' => self::num($name['size'] ?? 64, 12, 220),
                'tracking' => self::num($name['tracking'] ?? 0, -100, 800),
                'color' => self::color($name['color'] ?? null, '#111111'),
                'case' => in_array($name['case'] ?? null, self::CASES, true) ? $name['case'] : 'none',
            ],
            'slogan' => [
                'text' => self::text($slogan['text'] ?? '', 80),
                'font' => $font($slogan['font'] ?? ($name['font'] ?? null)),
                'size' => self::num($slogan['size'] ?? 22, 8, 120),
                'tracking' => self::num($slogan['tracking'] ?? 80, -100, 800),
                'color' => self::color($slogan['color'] ?? null, '#555555'),
                'case' => in_array($slogan['case'] ?? null, self::CASES, true) ? $slogan['case'] : 'none',
            ],
            'symbol' => [
                'id' => $symbolId,
                'color' => self::color($symbol['color'] ?? null, '#111111'),
                'color2' => self::color($symbol['color2'] ?? null, '#888888'),
                'scale' => self::num($symbol['scale'] ?? 1, 0.3, 2.5),
                'dx' => self::num($symbol['dx'] ?? 0, -300, 300),
                'dy' => self::num($symbol['dy'] ?? 0, -300, 300),
                'mono' => [
                    'text' => self::text($mono['text'] ?? '', 3),
                    'font' => $font($mono['font'] ?? ($name['font'] ?? null)),
                    'color' => self::color($mono['color'] ?? null, '#FFFFFF'),
                    'size' => self::num($mono['size'] ?? 0.46, 0.15, 0.8),
                ],
            ],
            'badge' => [
                'shape' => $badgeShape,
                'color' => self::color($badge['color'] ?? null, '#111111'),
            ],
        ];
    }

    public static function color(mixed $v, string $default): string
    {
        return is_string($v) && preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtoupper($v) : $default;
    }

    public static function num(mixed $v, float $min, float $max): float
    {
        $n = is_numeric($v) ? (float) $v : $min;

        return round(max($min, min($max, $n)), 3);
    }

    public static function text(mixed $v, int $max): string
    {
        if (! is_string($v)) {
            return '';
        }
        $v = preg_replace('/[\x00-\x1F\x7F]/u', '', $v) ?? '';

        return trim(mb_substr($v, 0, $max));
    }

    public static function initials(string $name): string
    {
        $words = preg_split('/[\s\-&]+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: ['X'];
        $letters = array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2));

        return implode('', $letters);
    }
}
