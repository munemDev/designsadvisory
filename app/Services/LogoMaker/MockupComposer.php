<?php

namespace App\Services\LogoMaker;

/**
 * Composites a rendered logo into original SVG mockup scenes (800×600).
 * The logo is nested as an <svg> with the design's own 600×400 viewBox, so the actual customer
 * design — not a static image — appears in every scene.
 */
class MockupComposer
{
    public const SCENES = [
        'business-card' => 'Business cards',
        'letterhead' => 'Letterhead & envelope',
        'website' => 'Website header',
        'social' => 'Social media profile',
        'signage' => 'Storefront sign',
        'packaging' => 'Packaging',
        'tshirt' => 'T-shirt',
    ];

    private static int $seq = 0;

    public function __construct(private LogoRenderer $renderer) {}

    public function scene(string $scene, array $cfg, bool $standalone = false): string
    {
        $primary = $cfg['symbol']['color'] ?? '#111111';
        $accent = $cfg['symbol']['color2'] ?? '#888888';
        $ink = $cfg['name']['color'] ?? '#111111';
        $bg = $cfg['transparent'] ? '#FFFFFF' : $cfg['bg'];
        $logo = fn (float $x, float $y, float $w, ?array $override = null) => $this->nest($override ?? $cfg, $x, $y, $w);
        $onWhite = array_replace_recursive($cfg, ['transparent' => true]);
        $uid = ++self::$seq;
        $label = htmlspecialchars(($cfg['name']['text'] ?? 'Logo').' — '.(self::SCENES[$scene] ?? $scene), ENT_XML1 | ENT_QUOTES);

        $body = match ($scene) {
            'business-card' => '<rect width="800" height="600" fill="#ECEAE6"/>'
                    .'<g transform="rotate(5 570 230)"><rect x="400" y="130" width="340" height="194" rx="10" fill="#000" opacity=".12" transform="translate(8 12)"/>'
                    .'<rect x="400" y="130" width="340" height="194" rx="10" fill="#FFFFFF"/>'.$logo(560, 146, 160, $onWhite)
                    .'<rect x="430" y="238" width="150" height="10" rx="5" fill="'.$ink.'"/><rect x="430" y="258" width="100" height="7" rx="3.5" fill="'.$accent.'"/>'
                    .'<rect x="430" y="284" width="170" height="6" rx="3" fill="#B9B6B0"/><rect x="430" y="298" width="130" height="6" rx="3" fill="#B9B6B0"/>'
                    .'<rect x="400" y="314" width="340" height="10" fill="'.$primary.'"/></g>'
                    .'<g transform="rotate(-7 240 350)"><rect x="70" y="252" width="340" height="194" rx="10" fill="#000" opacity=".14" transform="translate(10 14)"/>'
                    .'<rect x="70" y="252" width="340" height="194" rx="10" fill="'.$bg.'"/>'.$logo(95, 266, 290).'</g>',
            'letterhead' => '<rect width="800" height="600" fill="#E9ECEF"/>'
                .'<g transform="rotate(-4 560 430)"><rect x="410" y="300" width="330" height="200" rx="4" fill="#000" opacity=".1" transform="translate(8 10)"/><rect x="410" y="300" width="330" height="200" rx="4" fill="#FFFFFF"/>'
                .$logo(424, 312, 120, $onWhite).'<path d="M410 300l165 110 165-110" fill="none" stroke="#E3E3E3" stroke-width="2"/><rect x="560" y="440" width="140" height="8" rx="4" fill="#C9C9C9"/><rect x="560" y="456" width="100" height="8" rx="4" fill="#C9C9C9"/></g>'
                .'<rect x="110" y="40" width="370" height="524" rx="3" fill="#000" opacity=".1" transform="translate(8 10)"/><rect x="110" y="40" width="370" height="524" rx="3" fill="#FFFFFF"/>'
                .$logo(126, 52, 150, $onWhite).'<rect x="110" y="40" width="6" height="524" fill="'.$primary.'"/>'
                .implode('', array_map(fn ($i) => '<rect x="146" y="'.(170 + $i * 20).'" width="'.($i % 4 === 3 ? 190 : 300).'" height="7" rx="3.5" fill="#D5D5D5"/>', range(0, 14)))
                .'<rect x="146" y="520" width="300" height="1.5" fill="'.$accent.'"/>',
            'website' => '<rect width="800" height="600" fill="#DDE3EA"/><rect x="60" y="60" width="680" height="480" rx="14" fill="#000" opacity=".12" transform="translate(0 12)"/>'
                .'<rect x="60" y="60" width="680" height="480" rx="14" fill="#FFFFFF"/><path d="M60 74a14 14 0 0 1 14-14h652a14 14 0 0 1 14 14v22H60z" fill="#F1F3F5"/>'
                .'<circle cx="82" cy="78" r="5" fill="#FF6159"/><circle cx="98" cy="78" r="5" fill="#FFBD2E"/><circle cx="114" cy="78" r="5" fill="#28C941"/><rect x="250" y="71" width="300" height="14" rx="7" fill="#FFFFFF"/>'
                .$logo(66, 98, 150, $onWhite)
                .'<rect x="430" y="140" width="50" height="8" rx="4" fill="#9AA0A6"/><rect x="496" y="140" width="50" height="8" rx="4" fill="#9AA0A6"/><rect x="562" y="140" width="50" height="8" rx="4" fill="#9AA0A6"/><rect x="630" y="130" width="84" height="28" rx="14" fill="'.$primary.'"/>'
                .'<rect x="60" y="196" width="680" height="1" fill="#ECEFF1"/><rect x="100" y="250" width="300" height="26" rx="6" fill="'.$ink.'"/><rect x="100" y="288" width="240" height="26" rx="6" fill="'.$ink.'"/>'
                .'<rect x="100" y="334" width="280" height="9" rx="4.5" fill="#B0B6BC"/><rect x="100" y="352" width="230" height="9" rx="4.5" fill="#B0B6BC"/><rect x="100" y="386" width="120" height="36" rx="18" fill="'.$primary.'"/>'
                .'<rect x="450" y="230" width="250" height="230" rx="16" fill="'.$bg.'" stroke="#ECEFF1"/>'.$logo(460, 278, 230)
                .'<rect x="100" y="470" width="180" height="40" rx="8" fill="#F5F6F7"/><rect x="290" y="470" width="180" height="40" rx="8" fill="#F5F6F7"/>',
            'social' => '<rect width="800" height="600" fill="#F3F0EA"/><rect x="170" y="40" width="460" height="520" rx="22" fill="#FFFFFF" stroke="#E6E2DA"/>'
                .'<path d="M170 62a22 22 0 0 1 22-22h416a22 22 0 0 1 22 22v128H170z" fill="'.$primary.'"/><path d="M170 160c80-40 160 20 240-10s140-30 220 0v40H170z" fill="'.$accent.'" opacity=".35"/>'
                .'<circle cx="270" cy="200" r="66" fill="#FFFFFF"/><circle cx="270" cy="200" r="58" fill="'.$bg.'"/>'
                .'<clipPath id="avatarClip'.$uid.'"><circle cx="270" cy="200" r="58"/></clipPath><g clip-path="url(#avatarClip'.$uid.')">'.$logo(198, 152, 144).'</g>'
                .'<rect x="200" y="290" width="200" height="16" rx="8" fill="'.$ink.'"/><rect x="200" y="316" width="130" height="10" rx="5" fill="#A5A29C"/>'
                .'<rect x="460" y="230" width="140" height="36" rx="18" fill="'.$primary.'"/>'
                .implode('', array_map(fn ($i) => '<rect x="'.(200 + ($i % 3) * 136).'" y="'.(360 + intdiv($i, 3) * 96).'" width="128" height="88" rx="8" fill="'.($i % 2 ? '#EFECE6' : $bg).'"/>', range(0, 5)))
                .$logo(204, 370, 120),
            'signage' => '<defs><linearGradient id="wall'.$uid.'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#C9C3B8"/><stop offset="1" stop-color="#A59E92"/></linearGradient></defs>'
                .'<rect width="800" height="600" fill="url(#wall'.$uid.')"/>'.implode('', array_map(fn ($i) => '<rect x="0" y="'.($i * 40).'" width="800" height="1.5" fill="#000" opacity=".06"/>', range(0, 15)))
                .'<rect x="0" y="470" width="800" height="130" fill="#3A3631"/><rect x="0" y="470" width="800" height="8" fill="#2A2723"/>'
                .'<rect x="150" y="96" width="500" height="290" rx="8" fill="#000" opacity=".25" transform="translate(12 18)"/><rect x="150" y="96" width="500" height="290" rx="8" fill="'.$bg.'"/>'
                .'<rect x="150" y="96" width="500" height="290" rx="8" fill="none" stroke="'.$primary.'" stroke-width="6"/>'.$logo(175, 108, 450)
                .'<circle cx="170" cy="116" r="4" fill="#8F8F8F"/><circle cx="630" cy="116" r="4" fill="#8F8F8F"/><circle cx="170" cy="366" r="4" fill="#8F8F8F"/><circle cx="630" cy="366" r="4" fill="#8F8F8F"/>',
            'packaging' => '<rect width="800" height="600" fill="#EEF0EC"/><ellipse cx="400" cy="520" rx="300" ry="26" fill="#000" opacity=".1"/>'
                .'<path d="M180 180l220-70 220 70-220 70z" fill="'.$primary.'"/><path d="M180 180v260l220 80V250z" fill="'.$bg.'"/><path d="M620 180v260l-220 80V250z" fill="#000" opacity=".12"/><path d="M620 180v260l-220 80V250z" fill="'.$bg.'" opacity=".85"/>'
                .'<g transform="matrix(1 .36 0 1 0 0)">'.$logo(190, 168, 200).'</g>'
                .'<g transform="matrix(1 -.36 0 1 0 0)">'.'<rect x="440" y="470" width="150" height="10" rx="5" fill="'.$accent.'"/><rect x="440" y="490" width="110" height="8" rx="4" fill="'.$ink.'" opacity=".5"/></g>',
            'tshirt' => '<rect width="800" height="600" fill="#E7E4DF"/>'
                .'<path d="M290 90c20 22 60 34 110 34s90-12 110-34l120 50 60 120-80 40-30-50v320H220V250l-30 50-80-40 60-120z" fill="#000" opacity=".1" transform="translate(6 10)"/>'
                .'<path d="M290 90c20 22 60 34 110 34s90-12 110-34l120 50 60 120-80 40-30-50v320H220V250l-30 50-80-40 60-120z" fill="#FAFAF8"/>'
                .'<path d="M290 90c20 22 60 34 110 34s90-12 110-34" fill="none" stroke="#DDD9D2" stroke-width="10"/>'
                .$logo(300, 190, 200, $onWhite),
            default => '',
        };

        $defs = $standalone ? $this->renderer->fontDefsFor($cfg) : '';

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" role="img" aria-label="'.$label.'">'.$defs.$body.'</svg>';
    }

    private function nest(array $cfg, float $x, float $y, float $w): string
    {
        $h = $w * LogoRenderer::H / LogoRenderer::W;

        return '<svg x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.round($h, 2).'" viewBox="0 0 '.LogoRenderer::W.' '.LogoRenderer::H.'">'
            .$this->renderer->inner(array_replace($cfg, ['transparent' => true])).'</svg>';
    }
}
