<?php

namespace App\Services\LogoMaker;

/**
 * Renders a normalized design config to SVG.
 *
 * The algorithm is mirrored 1:1 in resources/js/logo-maker/renderer.js (browser editor);
 * keep both in sync. Text widths use measured per-glyph advances (font-metrics.json) so layout
 * is identical on server and client without a font shaping library.
 */
class LogoRenderer
{
    public const W = 600;

    public const H = 400;

    public const PAD = 36;

    public const SYMBOL_BASE = 120;

    public function __construct(private EngineAssets $assets) {}

    /** Full standalone SVG document. */
    public function render(array $cfg, bool $embedFonts = false, ?int $width = null): string
    {
        $parts = $this->compose($cfg);
        $defs = $embedFonts ? $this->fontFaceDefs($parts['fonts']) : '';
        $bg = $cfg['transparent'] ? '' : '<rect width="'.self::W.'" height="'.self::H.'" fill="'.$cfg['bg'].'"/>';
        $dims = $width ? ' width="'.$width.'" height="'.round($width * self::H / self::W).'"' : '';
        $label = htmlspecialchars($cfg['name']['text'].' logo', ENT_XML1 | ENT_QUOTES);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.self::W.' '.self::H.'"'.$dims.' role="img" aria-label="'.$label.'">'
            .$defs.$bg.$parts['body'].'</svg>';
    }

    /** Inner markup (no <svg> root) for nesting inside mockups. */
    public function inner(array $cfg, bool $withBackground = false): string
    {
        $parts = $this->compose($cfg);
        $bg = ($withBackground && ! $cfg['transparent']) ? '<rect width="'.self::W.'" height="'.self::H.'" fill="'.$cfg['bg'].'"/>' : '';

        return $bg.$parts['body'];
    }

    /** <defs> with base64-embedded @font-face rules for every font the design uses. */
    public function fontDefsFor(array $cfg): string
    {
        return $this->fontFaceDefs($this->compose($cfg)['fonts']);
    }

    public function textWidth(string $text, string $fontSlug, float $size, float $tracking): float
    {
        $m = $this->assets->font($fontSlug)['metrics'];
        $adv = $m['adv'] ?? [];
        $avg = $m['avg'] ?? 550;
        $sum = 0;
        $n = 0;
        foreach (mb_str_split($text) as $ch) {
            $sum += $adv[$ch] ?? $avg;
            $n++;
        }

        return $sum / 1000 * $size + max(0, $n - 1) * $tracking / 1000 * $size;
    }

    public function capHeight(string $fontSlug, float $size): float
    {
        return ($this->assets->font($fontSlug)['metrics']['cap'] ?? 700) / 1000 * $size;
    }

    public static function applyCase(string $t, string $case): string
    {
        return match ($case) {
            'upper' => mb_strtoupper($t),
            'lower' => mb_strtolower($t),
            'title' => mb_convert_case($t, MB_CASE_TITLE),
            default => $t,
        };
    }

    /** @return array{body: string, fonts: array<string>} */
    private function compose(array $cfg): array
    {
        $els = [];
        $fonts = [];
        $sym = $cfg['symbol'];
        $symbolDef = $this->assets->symbol($sym['id']);
        $hasSymbol = $cfg['layout'] !== 'wordmark' && $symbolDef !== null;
        $S = self::SYMBOL_BASE * $sym['scale'];

        // ---- text block (name + optional slogan), measured in local coords with top at y=0
        $nameText = self::applyCase($cfg['name']['text'], $cfg['name']['case']);
        $n = $cfg['name'];
        $nameW = $this->textWidth($nameText, $n['font'], $n['size'], $n['tracking']);
        $nameCap = $this->capHeight($n['font'], $n['size']);
        $fonts[] = $n['font'];
        $lines = [['text' => $nameText, 'w' => $nameW, 'cap' => $nameCap, 'style' => $n]];
        $blockW = $nameW;
        $blockH = $nameCap;
        $sl = $cfg['slogan'];
        if ($sl['text'] !== '') {
            $slText = self::applyCase($sl['text'], $sl['case']);
            $slW = $this->textWidth($slText, $sl['font'], $sl['size'], $sl['tracking']);
            $slCap = $this->capHeight($sl['font'], $sl['size']);
            $gapLine = $n['size'] * 0.34;
            $lines[] = ['text' => $slText, 'w' => $slW, 'cap' => $slCap, 'style' => $sl, 'gap' => $gapLine];
            $blockW = max($blockW, $slW);
            $blockH += $gapLine + $slCap;
            $fonts[] = $sl['font'];
        }
        $accentH = 0;
        if ($cfg['layout'] === 'wordmark' && $cfg['accent']) {
            $accentH = max(4, $n['size'] * 0.07);
        }

        $layout = $hasSymbol ? $cfg['layout'] : 'wordmark';
        $gap = $cfg['gap'];

        // anchor helper for a line inside the block
        $lineX = function (float $blockX, float $bw, float $lw, string $align) {
            return match ($align) {
                'left' => $blockX,
                'right' => $blockX + $bw - $lw,
                default => $blockX + ($bw - $lw) / 2,
            };
        };

        $placeText = function (float $bx, float $by, string $align) use (&$els, $lines, $blockW, $lineX, $cfg, $accentH, $n) {
            $y = $by;
            foreach ($lines as $i => $l) {
                if ($i > 0) {
                    $y += $l['gap'];
                }
                $y += $l['cap'];
                $els[] = ['t' => 'text', 'x' => $lineX($bx, $blockW, $l['w'], $align), 'y' => $y, 'text' => $l['text'], 's' => $l['style']];
                if ($i === 0 && $accentH > 0) {
                    $aw = max(24, $l['w'] * 0.28);
                    $ay = $y + $n['size'] * 0.16;
                    $els[] = ['t' => 'rect', 'x' => $lineX($bx, $blockW, $aw, $align), 'y' => $ay, 'w' => $aw, 'h' => $accentH, 'fill' => $cfg['symbol']['color2']];
                    $y = $ay + $accentH;
                }
            }

            return $y;
        };

        if ($layout === 'wordmark') {
            $placeText(0, 0, $cfg['align']);
        } elseif ($layout === 'inline') {
            $textTop = ($S - $blockH) / 2;
            $els[] = ['t' => 'symbol', 'x' => $sym['dx'], 'y' => $sym['dy'], 'size' => $S];
            $placeText($S + $gap, $textTop, 'left');
        } elseif ($layout === 'badge') {
            // symbol on top, text block below, all inside a container shape.
            // The symbol scales with the text block so it stays the visual anchor of the badge.
            $S = max(self::SYMBOL_BASE, $blockW * 0.42) * $sym['scale'];
            $innerW = max($S, $blockW);
            $sx = ($innerW - $S) / 2;
            $els[] = ['t' => 'symbol', 'x' => $sx + $sym['dx'], 'y' => $sym['dy'], 'size' => $S];
            $placeText(($innerW - $blockW) / 2, $S + $gap, 'center');
            $innerH = $S + $gap + $blockH;
            $D = sqrt($innerW ** 2 + $innerH ** 2) * 1.1;
            $cx = $innerW / 2;
            $cy = $innerH / 2;
            array_unshift($els, ['t' => 'badge', 'x' => $cx - $D / 2, 'y' => $cy - $D / 2, 'size' => $D]);
        } else { // stacked
            $innerW = max($S, $blockW);
            $sx = match ($cfg['align']) {
                'left' => 0, 'right' => $innerW - $S, default => ($innerW - $S) / 2,
            };
            $els[] = ['t' => 'symbol', 'x' => $sx + $sym['dx'], 'y' => $sym['dy'], 'size' => $S];
            $bx = match ($cfg['align']) {
                'left' => 0, 'right' => $innerW - $blockW, default => ($innerW - $blockW) / 2,
            };
            $placeText($bx, $S + $gap, $cfg['align']);
        }

        // ---- bounding box (text boxes use cap height; descenders allowed to overflow slightly)
        [$minX, $minY, $maxX, $maxY] = [INF, INF, -INF, -INF];
        foreach ($els as $e) {
            [$x1, $y1, $x2, $y2] = match ($e['t']) {
                'text' => [$e['x'], $e['y'] - $this->capHeight($e['s']['font'], $e['s']['size']), $e['x'] + $this->textWidth($e['text'], $e['s']['font'], $e['s']['size'], $e['s']['tracking']), $e['y']],
                'rect' => [$e['x'], $e['y'], $e['x'] + $e['w'], $e['y'] + $e['h']],
                default => [$e['x'], $e['y'], $e['x'] + $e['size'], $e['y'] + $e['size']],
            };
            $minX = min($minX, $x1);
            $minY = min($minY, $y1);
            $maxX = max($maxX, $x2);
            $maxY = max($maxY, $y2);
        }
        $bw = max(1, $maxX - $minX);
        $bh = max(1, $maxY - $minY);
        $scale = min(1, (self::W - 2 * self::PAD) / $bw, (self::H - 2 * self::PAD) / $bh);
        $tx = (self::W - $bw * $scale) / 2 - $minX * $scale;
        $ty = (self::H - $bh * $scale) / 2 - $minY * $scale;

        $body = '<g transform="translate('.self::r($tx).' '.self::r($ty).') scale('.self::r($scale, 4).')">';
        foreach ($els as $e) {
            $body .= match ($e['t']) {
                'text' => $this->textEl($e['x'], $e['y'], $e['text'], $e['s']),
                'rect' => '<rect x="'.self::r($e['x']).'" y="'.self::r($e['y']).'" width="'.self::r($e['w']).'" height="'.self::r($e['h']).'" rx="'.self::r($e['h'] / 2).'" fill="'.$e['fill'].'"/>',
                'symbol' => $this->symbolEl($e['x'], $e['y'], $e['size'], $cfg, $fonts),
                'badge' => $this->badgeEl($e['x'], $e['y'], $e['size'], $cfg),
            };
        }
        $body .= '</g>';

        return ['body' => $body, 'fonts' => array_values(array_unique($fonts))];
    }

    private function textEl(float $x, float $y, string $text, array $s): string
    {
        return '<text x="'.self::r($x).'" y="'.self::r($y).'" font-family="\'LF-'.$s['font'].'\'" font-size="'.self::r($s['size']).'"'
            .($s['tracking'] != 0 ? ' letter-spacing="'.self::r($s['tracking'] / 1000 * $s['size']).'"' : '')
            .' fill="'.$s['color'].'" style="font-kerning:none" xml:space="preserve">'.htmlspecialchars($text, ENT_XML1 | ENT_QUOTES).'</text>';
    }

    private function symbolEl(float $x, float $y, float $size, array $cfg, array &$fonts): string
    {
        $sym = $cfg['symbol'];
        $def = $this->assets->symbol($sym['id']);
        $inner = strtr($def['svg'], ['{c1}' => $sym['color'], '{c2}' => $sym['color2']]);
        $out = '<g transform="translate('.self::r($x).' '.self::r($y).') scale('.self::r($size / 100, 4).')">'.$inner;
        if ($def['kind'] === 'container') {
            $mono = $sym['mono'];
            $text = $mono['text'] !== '' ? $mono['text'] : DesignConfig::initials($cfg['name']['text']);
            $fs = 100 * $mono['size'];
            $w = $this->textWidth($text, $mono['font'], $fs, 0);
            $cap = $this->capHeight($mono['font'], $fs);
            $fonts[] = $mono['font'];
            $out .= '<text x="'.self::r(50 - $w / 2).'" y="'.self::r(50 + $cap / 2).'" font-family="\'LF-'.$mono['font'].'\'" font-size="'.self::r($fs).'" fill="'.$mono['color'].'" style="font-kerning:none">'
                .htmlspecialchars($text, ENT_XML1 | ENT_QUOTES).'</text>';
        }

        return $out.'</g>';
    }

    private function badgeEl(float $x, float $y, float $size, array $cfg): string
    {
        $def = $this->assets->symbol($cfg['badge']['shape']) ?? $this->assets->symbol('ct-ring');
        $c = $cfg['badge']['color'];
        $inner = strtr($def['svg'] ?? '', ['{c1}' => $c, '{c2}' => $c]);

        return '<g transform="translate('.self::r($x).' '.self::r($y).') scale('.self::r($size / 100, 4).')">'.$inner.'</g>';
    }

    /** @param array<string> $slugs */
    private function fontFaceDefs(array $slugs): string
    {
        $css = '';
        foreach (array_unique($slugs) as $slug) {
            $f = $this->assets->font($slug);
            $path = public_path('assets/fonts/logo/'.($f['file'] ?? ''));
            if (! empty($f['file']) && is_file($path)) {
                $css .= "@font-face{font-family:'LF-{$slug}';src:url(data:font/woff2;base64,".base64_encode((string) file_get_contents($path)).") format('woff2');}";
            }
        }

        return $css ? '<defs><style>'.$css.'</style></defs>' : '';
    }

    private static function r(float $v, int $p = 2): string
    {
        $s = number_format($v, $p, '.', '');

        return str_contains($s, '.') ? rtrim(rtrim($s, '0'), '.') : $s;
    }
}
