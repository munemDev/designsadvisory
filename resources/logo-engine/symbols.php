<?php

/*
 * Original logo-engine symbol library, drawn for this project (no third-party artwork).
 * Each symbol is inner SVG markup for a 0 0 100 100 box. Colour slots: {c1} primary, {c2} secondary.
 * kind: icon | abstract | container (containers hold monogram initials; {mono} area is the centre).
 * industries: industry slugs (see IndustrySeeder) used to rank symbols during generation.
 */

$poly = function (int $points, float $outer, float $inner, float $rot = -90.0): string {
    $d = '';
    for ($i = 0; $i < $points * 2; $i++) {
        $r = $i % 2 === 0 ? $outer : $inner;
        $a = deg2rad($rot + $i * 180 / $points);
        $d .= ($i === 0 ? 'M' : 'L').round(50 + $r * cos($a), 2).' '.round(50 + $r * sin($a), 2);
    }

    return $d.'Z';
};

$gear = function (int $teeth, float $outer, float $inner, float $hole) {
    $d = '';
    $step = 360 / $teeth;
    for ($i = 0; $i < $teeth; $i++) {
        $a0 = $i * $step;
        foreach ([[0, $inner], [$step * 0.18, $outer], [$step * 0.5, $outer], [$step * 0.68, $inner]] as $k => [$off, $r]) {
            $a = deg2rad($a0 + $off);
            $d .= (($i === 0 && $k === 0) ? 'M' : 'L').round(50 + $r * cos($a), 2).' '.round(50 + $r * sin($a), 2);
        }
    }
    $d .= 'Z';
    // hole as a second subpath (evenodd)
    $d .= 'M'.(50 + $hole).' 50A'.$hole.' '.$hole.' 0 1 0 '.(50 - $hole).' 50A'.$hole.' '.$hole.' 0 1 0 '.(50 + $hole).' 50Z';

    return $d;
};

$rays = function (int $n, float $r1, float $r2) {
    $out = '';
    for ($i = 0; $i < $n; $i++) {
        $a = deg2rad($i * 360 / $n);
        $out .= 'M'.round(50 + $r1 * cos($a), 2).' '.round(50 + $r1 * sin($a), 2).'L'.round(50 + $r2 * cos($a), 2).' '.round(50 + $r2 * sin($a), 2);
    }

    return $out;
};

$petals = function (int $n, float $len, float $w) {
    $out = '';
    for ($i = 0; $i < $n; $i++) {
        $deg = $i * 360 / $n;
        $out .= '<ellipse cx="50" cy="'.(50 - $len / 2).'" rx="'.$w.'" ry="'.($len / 2).'" transform="rotate('.$deg.' 50 50)" fill="'.($i % 2 ? '{c2}' : '{c1}').'"/>';
    }

    return $out;
};

return [
    // ---------- Pictorial icons ----------
    ['slug' => 'leaf', 'name' => 'Leaf', 'kind' => 'icon', 'tags' => ['nature', 'eco', 'organic', 'growth', 'green'], 'industries' => ['eco-friendly-green', 'agriculture-farming', 'nutrition-life-style', 'landscaping-yard-care', 'spa-salon', 'cosmetics-jewelry'], 'styles' => ['pictorial', 'minimal', 'modern'],
        'svg' => '<path fill="{c1}" d="M84 14C48 14 20 34 18 66c0 7 2 13 4 17 7-22 22-37 42-47-17 14-28 31-32 50 4 1 8 2 13 2 27 0 41-25 41-58 0-5-1-11-2-16z"/>'],
    ['slug' => 'sprout', 'name' => 'Sprout', 'kind' => 'icon', 'tags' => ['growth', 'nature', 'start'], 'industries' => ['agriculture-farming', 'eco-friendly-green', 'education', 'children', 'business-consulting'], 'styles' => ['pictorial', 'minimal'],
        'svg' => '<path fill="{c1}" d="M47 88V52h6v36z"/><path fill="{c1}" d="M50 54C50 34 36 22 14 22c0 22 14 34 36 32z"/><path fill="{c2}" d="M50 46c0-20 14-32 36-32 0 22-14 34-36 32z"/>'],
    ['slug' => 'tree', 'name' => 'Tree', 'kind' => 'icon', 'tags' => ['nature', 'outdoor', 'family'], 'industries' => ['landscaping-yard-care', 'adventure-outdoor', 'family', 'eco-friendly-green', 'community-foundations'], 'styles' => ['pictorial', 'emblem'],
        'svg' => '<circle fill="{c1}" cx="50" cy="38" r="26"/><circle fill="{c1}" cx="30" cy="52" r="16"/><circle fill="{c1}" cx="70" cy="52" r="16"/><path fill="{c2}" d="M46 56h8v32h-8z"/>'],
    ['slug' => 'mountain', 'name' => 'Peaks', 'kind' => 'icon', 'tags' => ['outdoor', 'adventure', 'travel', 'strength'], 'industries' => ['adventure-outdoor', 'travel-hospitality', 'sports', 'fitness-physical-training', 'construction'], 'styles' => ['pictorial', 'emblem', 'modern'],
        'svg' => '<path fill="{c1}" d="M6 82 38 28l18 30 10-16 28 40z"/><path fill="{c2}" d="M38 28l9 15-5 3-4-4-5 5-4-3z"/>'],
    ['slug' => 'sun', 'name' => 'Sun', 'kind' => 'icon', 'tags' => ['energy', 'warm', 'travel', 'summer'], 'industries' => ['travel-hospitality', 'eco-friendly-green', 'pool-hot-tubs', 'events', 'children'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<circle fill="{c1}" cx="50" cy="50" r="20"/><path fill="none" stroke="{c2}" stroke-width="6" stroke-linecap="round" d="'.$rays(12, 30, 42).'"/>'],
    ['slug' => 'wave', 'name' => 'Wave', 'kind' => 'icon', 'tags' => ['water', 'ocean', 'flow', 'travel'], 'industries' => ['pool-hot-tubs', 'aviation-marine', 'travel-hospitality', 'cleaning-services', 'spa-salon'], 'styles' => ['pictorial', 'abstract', 'modern'],
        'svg' => '<path fill="{c1}" d="M10 60c10-12 20-12 30 0s20 12 30 0 15-10 20-6v14c-5-4-10-6-20 6s-20 12-30 0-20-12-30 0z"/><path fill="{c2}" d="M10 40c10-12 20-12 30 0s20 12 30 0 15-10 20-6v12c-5-4-10-6-20 6s-20 12-30 0-20-12-30 0z"/>'],
    ['slug' => 'drop', 'name' => 'Drop', 'kind' => 'icon', 'tags' => ['water', 'clean', 'pure'], 'industries' => ['cleaning-services', 'pool-hot-tubs', 'spa-salon', 'healthcare-physician', 'pharmaceutical-bio-tech'], 'styles' => ['pictorial', 'minimal'],
        'svg' => '<path fill="{c1}" d="M50 8C38 28 22 44 22 62a28 28 0 0 0 56 0C78 44 62 28 50 8z"/><path fill="{c2}" d="M36 62c0 9 6 16 14 17v-6c-5-1-8-6-8-11z"/>'],
    ['slug' => 'house', 'name' => 'House', 'kind' => 'icon', 'tags' => ['home', 'property', 'shelter'], 'industries' => ['mortgage-real-estate', 'construction', 'furniture-interior', 'cleaning-services', 'insurance', 'family'], 'styles' => ['pictorial', 'combination'],
        'svg' => '<path fill="{c1}" d="M50 12 8 48h12v40h22V66h16v22h22V48h12z"/><path fill="{c2}" d="M64 20h10v18l-10-9z"/>'],
    ['slug' => 'key', 'name' => 'Key', 'kind' => 'icon', 'tags' => ['property', 'security', 'access'], 'industries' => ['mortgage-real-estate', 'security', 'insurance', 'travel-hospitality'], 'styles' => ['pictorial', 'minimal'],
        'svg' => '<path fill="{c1}" fill-rule="evenodd" d="M34 14a22 22 0 1 1 0 44 22 22 0 0 1 0-44zm0 12a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/><path fill="{c1}" d="M50 44 86 80l-8 8-6-6-6 6-6-6 4-4-4-4 6-6-14-14z"/>'],
    ['slug' => 'skyline', 'name' => 'Skyline', 'kind' => 'icon', 'tags' => ['city', 'property', 'corporate'], 'industries' => ['mortgage-real-estate', 'construction', 'business-consulting', 'staffing-recruiting', 'insurance'], 'styles' => ['pictorial', 'corporate'],
        'svg' => '<path fill="{c1}" d="M12 88V52h16v36zM32 88V22h18v66zM54 88V38h16v50zM74 88V60h14v28z"/><path fill="{c2}" d="M36 30h4v4h-4zm6 0h4v4h-4zm-6 10h4v4h-4zm6 0h4v4h-4zm-6 10h4v4h-4zm6 0h4v4h-4z"/>'],
    ['slug' => 'gear', 'name' => 'Gear', 'kind' => 'icon', 'tags' => ['engineering', 'mechanic', 'industry', 'service'], 'industries' => ['industrial', 'automotive', 'construction', 'services', 'computer-networking', 'technology'], 'styles' => ['pictorial', 'corporate'],
        'svg' => '<path fill="{c1}" fill-rule="evenodd" d="'.$gear(10, 40, 31, 13).'"/>'],
    ['slug' => 'wrench', 'name' => 'Wrench', 'kind' => 'icon', 'tags' => ['repair', 'tools', 'service', 'handyman'], 'industries' => ['automotive', 'services', 'construction', 'industrial', 'pool-hot-tubs'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" d="M70 10a22 22 0 0 0-21 29L12 76a8 8 0 0 0 12 12l37-37a22 22 0 0 0 29-21l-13 9-11-4-4-11z"/>'],
    ['slug' => 'car', 'name' => 'Car', 'kind' => 'icon', 'tags' => ['auto', 'drive', 'transport'], 'industries' => ['automotive', 'logistics-transportation', 'travel-hospitality'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" d="M20 44 28 26c2-4 5-6 9-6h26c4 0 7 2 9 6l8 18c6 1 10 5 10 11v15H10V55c0-6 4-10 10-11zm11 0h38l-6-14H37z"/><circle fill="{c2}" cx="28" cy="72" r="9"/><circle fill="{c2}" cx="72" cy="72" r="9"/>'],
    ['slug' => 'plane', 'name' => 'Plane', 'kind' => 'icon', 'tags' => ['travel', 'flight', 'logistics'], 'industries' => ['aviation-marine', 'travel-hospitality', 'logistics-transportation'], 'styles' => ['pictorial', 'modern'],
        'svg' => '<path fill="{c1}" d="M46 10c3-3 8-3 8 3v27l32 18v9l-32-9v18l9 7v7l-13-4-13 4v-7l9-7V58l-32 9v-9l32-18V13c0-1 0-2 0-3z"/>'],
    ['slug' => 'globe', 'name' => 'Globe', 'kind' => 'icon', 'tags' => ['world', 'global', 'network', 'internet'], 'industries' => ['internet-web', 'logistics-transportation', 'communications', 'travel-hospitality', 'education', 'computer-networking'], 'styles' => ['pictorial', 'corporate'],
        'svg' => '<circle fill="none" stroke="{c1}" stroke-width="6" cx="50" cy="50" r="36"/><ellipse fill="none" stroke="{c1}" stroke-width="5" cx="50" cy="50" rx="15" ry="36"/><path fill="none" stroke="{c2}" stroke-width="5" d="M16 38h68M16 62h68"/>'],
    ['slug' => 'heart', 'name' => 'Heart', 'kind' => 'icon', 'tags' => ['love', 'care', 'health', 'community'], 'industries' => ['healthcare-physician', 'dating', 'community-foundations', 'family', 'children', 'church-religious'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<path fill="{c1}" d="M50 86 15 52C3 40 8 17 27 15c10-1 18 5 23 13 5-8 13-14 23-13 19 2 24 25 12 37z"/>'],
    ['slug' => 'heart-pulse', 'name' => 'Pulse', 'kind' => 'icon', 'tags' => ['health', 'medical', 'care', 'fitness'], 'industries' => ['healthcare-physician', 'pharmaceutical-bio-tech', 'fitness-physical-training', 'dental'], 'styles' => ['pictorial', 'modern'],
        'svg' => '<path fill="{c1}" d="M50 86 15 52C3 40 8 17 27 15c10-1 18 5 23 13 5-8 13-14 23-13 19 2 24 25 12 37z"/><path fill="none" stroke="{c2}" stroke-width="6" stroke-linejoin="round" stroke-linecap="round" d="M14 48h18l6-12 10 24 7-14h31"/>'],
    ['slug' => 'medical-cross', 'name' => 'Medical cross', 'kind' => 'icon', 'tags' => ['health', 'medical', 'pharmacy', 'care'], 'industries' => ['healthcare-physician', 'pharmaceutical-bio-tech', 'dental', 'nutrition-life-style'], 'styles' => ['pictorial', 'minimal', 'corporate'],
        'svg' => '<path fill="{c1}" d="M38 10h24v28h28v24H62v28H38V62H10V38h28z"/><path fill="{c2}" d="M44 44h12v12H44z"/>'],
    ['slug' => 'tooth', 'name' => 'Tooth', 'kind' => 'icon', 'tags' => ['dental', 'smile', 'clinic'], 'industries' => ['dental', 'healthcare-physician'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" d="M31 12c-13 0-19 11-19 23 0 15 7 21 9 36 2 12 5 18 10 18 6 0 7-10 9-18 2-7 4-10 10-10s8 3 10 10c2 8 3 18 9 18 5 0 8-6 10-18 2-15 9-21 9-36 0-12-6-23-19-23-8 0-12 5-19 5s-11-5-19-5z"/><path fill="{c2}" d="M28 26c4-4 10-4 14 0-5 0-9 2-12 6z"/>'],
    ['slug' => 'dumbbell', 'name' => 'Dumbbell', 'kind' => 'icon', 'tags' => ['fitness', 'gym', 'strength', 'sport'], 'industries' => ['fitness-physical-training', 'sports', 'nutrition-life-style'], 'styles' => ['pictorial', 'bold'],
        'svg' => '<rect fill="{c1}" x="8" y="34" width="10" height="32" rx="3"/><rect fill="{c1}" x="20" y="24" width="12" height="52" rx="3"/><rect fill="{c2}" x="32" y="45" width="36" height="10"/><rect fill="{c1}" x="68" y="24" width="12" height="52" rx="3"/><rect fill="{c1}" x="82" y="34" width="10" height="32" rx="3"/>'],
    ['slug' => 'camera', 'name' => 'Camera', 'kind' => 'icon', 'tags' => ['photo', 'media', 'creative'], 'industries' => ['art-photography', 'entertainment-media', 'events', 'magazine'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" fill-rule="evenodd" d="M36 20h28l6 10h16c4 0 6 2 6 6v42c0 4-2 6-6 6H14c-4 0-6-2-6-6V36c0-4 2-6 6-6h16zm14 18a19 19 0 1 0 0 38 19 19 0 0 0 0-38z"/><circle fill="{c2}" cx="50" cy="57" r="11"/>'],
    ['slug' => 'scales', 'name' => 'Scales', 'kind' => 'icon', 'tags' => ['law', 'justice', 'balance', 'legal'], 'industries' => ['attorney-legal', 'politics', 'accounting-finance', 'insurance'], 'styles' => ['pictorial', 'classic', 'corporate'],
        'svg' => '<path fill="{c1}" d="M47 14h6v66h-6zM30 84h40v6H30zM16 26h68v6H16z"/><path fill="{c2}" d="M22 32 10 58h24zM78 32 66 58h24zM8 58h28a14 9 0 0 1-28 0zM64 58h28a14 9 0 0 1-28 0z"/>'],
    ['slug' => 'shield', 'name' => 'Shield', 'kind' => 'icon', 'tags' => ['protection', 'security', 'trust', 'insurance'], 'industries' => ['security', 'insurance', 'attorney-legal', 'computer-networking', 'accounting-finance'], 'styles' => ['pictorial', 'emblem', 'corporate'],
        'svg' => '<path fill="{c1}" d="M50 8 14 20v26c0 22 15 38 36 46 21-8 36-24 36-46V20z"/><path fill="{c2}" d="M42 64 28 50l6-6 8 8 22-22 6 6z"/>'],
    ['slug' => 'chart', 'name' => 'Growth chart', 'kind' => 'icon', 'tags' => ['finance', 'growth', 'business', 'data'], 'industries' => ['accounting-finance', 'business-consulting', 'staffing-recruiting', 'mortgage-real-estate', 'insurance'], 'styles' => ['pictorial', 'corporate', 'modern'],
        'svg' => '<path fill="{c1}" d="M14 86V60h14v26zM36 86V46h14v40zM58 86V32h14v54z"/><path fill="{c2}" d="M12 46 40 22l14 12 22-20h-10V8h20v20h-6V18L54 42 40 30 16 50z"/>'],
    ['slug' => 'lightbulb', 'name' => 'Idea bulb', 'kind' => 'icon', 'tags' => ['idea', 'creative', 'innovation', 'energy'], 'industries' => ['business-consulting', 'design-creative-services', 'education', 'technology', 'communications'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<path fill="{c1}" d="M50 8a30 30 0 0 0-18 54c4 3 6 7 6 11v3h24v-3c0-4 2-8 6-11A30 30 0 0 0 50 8z"/><path fill="{c2}" d="M38 80h24v5H38zm4 7h16l-3 5H45z"/>'],
    ['slug' => 'code', 'name' => 'Code', 'kind' => 'icon', 'tags' => ['software', 'developer', 'tech', 'web'], 'industries' => ['technology', 'internet-web', 'computer-networking', 'games'], 'styles' => ['pictorial', 'modern', 'minimal'],
        'svg' => '<path fill="{c1}" d="M34 24 8 50l26 26 7-7-19-19 19-19zM66 24l26 26-26 26-7-7 19-19-19-19z"/><path fill="{c2}" d="M55 16h10L45 84H35z"/>'],
    ['slug' => 'chip', 'name' => 'Chip', 'kind' => 'icon', 'tags' => ['tech', 'hardware', 'ai', 'computer'], 'industries' => ['technology', 'computer-networking', 'internet-web', 'industrial'], 'styles' => ['pictorial', 'modern'],
        'svg' => '<rect fill="{c1}" x="24" y="24" width="52" height="52" rx="8"/><rect fill="{c2}" x="38" y="38" width="24" height="24" rx="3"/><path fill="none" stroke="{c1}" stroke-width="5" d="M34 24V10M50 24V10M66 24V10M34 90V76M50 90V76M66 90V76M24 34H10M24 50H10M24 66H10M90 34H76M90 50H76M90 66H76"/>'],
    ['slug' => 'chat', 'name' => 'Chat bubble', 'kind' => 'icon', 'tags' => ['talk', 'communication', 'support', 'social'], 'industries' => ['communications', 'internet-web', 'staffing-recruiting', 'dating', 'business-consulting'], 'styles' => ['pictorial', 'playful', 'modern'],
        'svg' => '<path fill="{c1}" d="M20 14h60c6 0 10 4 10 10v36c0 6-4 10-10 10H44L24 88V70h-4c-6 0-10-4-10-10V24c0-6 4-10 10-10z"/><circle fill="{c2}" cx="32" cy="42" r="6"/><circle fill="{c2}" cx="50" cy="42" r="6"/><circle fill="{c2}" cx="68" cy="42" r="6"/>'],
    ['slug' => 'cup', 'name' => 'Coffee cup', 'kind' => 'icon', 'tags' => ['coffee', 'cafe', 'drink', 'food'], 'industries' => ['food-beverages', 'restaurant', 'retail'], 'styles' => ['pictorial', 'vintage'],
        'svg' => '<path fill="{c1}" d="M14 38h54v20c0 16-12 28-27 28S14 74 14 58z"/><path fill="none" stroke="{c1}" stroke-width="7" d="M67 44h7a10 10 0 0 1 0 20h-8"/><path fill="none" stroke="{c2}" stroke-width="5" stroke-linecap="round" d="M32 10c-6 6 6 10 0 18M46 10c-6 6 6 10 0 18"/>'],
    ['slug' => 'utensils', 'name' => 'Fork & knife', 'kind' => 'icon', 'tags' => ['food', 'restaurant', 'dining', 'chef'], 'industries' => ['restaurant', 'food-beverages', 'events', 'travel-hospitality'], 'styles' => ['pictorial', 'classic'],
        'svg' => '<path fill="{c1}" d="M24 10h4v22h4V10h4v22h4V10h4v26c0 6-4 10-9 11v43h-6V47c-5-1-9-5-9-11z"/><path fill="{c2}" d="M64 10c10 4 14 16 14 30v12h-6v38h-8z"/>'],
    ['slug' => 'chef-hat', 'name' => 'Chef hat', 'kind' => 'icon', 'tags' => ['chef', 'cooking', 'food', 'kitchen'], 'industries' => ['restaurant', 'food-beverages', 'events'], 'styles' => ['pictorial', 'mascot'],
        'svg' => '<path fill="{c1}" d="M28 62C14 60 8 48 12 38s16-14 24-8c2-12 10-18 14-18s12 6 14 18c8-6 20-2 24 8s-2 22-16 24v10H28z"/><rect fill="{c2}" x="28" y="76" width="44" height="12" rx="3"/>'],
    ['slug' => 'paw', 'name' => 'Paw', 'kind' => 'icon', 'tags' => ['pets', 'animals', 'vet'], 'industries' => ['pets-animals', 'children', 'family'], 'styles' => ['pictorial', 'playful', 'mascot'],
        'svg' => '<ellipse fill="{c1}" cx="50" cy="66" rx="22" ry="18"/><ellipse fill="{c1}" cx="22" cy="44" rx="9" ry="12" transform="rotate(-20 22 44)"/><ellipse fill="{c1}" cx="78" cy="44" rx="9" ry="12" transform="rotate(20 78 44)"/><ellipse fill="{c2}" cx="38" cy="22" rx="9" ry="12"/><ellipse fill="{c2}" cx="62" cy="22" rx="9" ry="12"/>'],
    ['slug' => 'book', 'name' => 'Open book', 'kind' => 'icon', 'tags' => ['education', 'learning', 'publishing', 'story'], 'industries' => ['education', 'printing-publishing', 'magazine', 'church-religious', 'children'], 'styles' => ['pictorial', 'classic'],
        'svg' => '<path fill="{c1}" d="M8 22c16-6 30-4 40 6v58C38 76 24 74 8 80z"/><path fill="{c2}" d="M92 22c-16-6-30-4-40 6v58c10-10 24-12 40-6z"/>'],
    ['slug' => 'graduation', 'name' => 'Graduation cap', 'kind' => 'icon', 'tags' => ['education', 'school', 'academy'], 'industries' => ['education', 'children', 'staffing-recruiting'], 'styles' => ['pictorial', 'classic'],
        'svg' => '<path fill="{c1}" d="M50 18 4 40l46 22 46-22z"/><path fill="{c2}" d="M24 52v18c0 8 12 14 26 14s26-6 26-14V52L50 64z"/><path fill="none" stroke="{c1}" stroke-width="4" d="M88 44v24"/>'],
    ['slug' => 'music', 'name' => 'Music note', 'kind' => 'icon', 'tags' => ['music', 'sound', 'entertainment', 'party'], 'industries' => ['entertainment-media', 'events', 'church-religious', 'games'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<path fill="{c1}" d="M38 22 82 12v52a12 10 0 1 1-8-9V30L46 36v38a12 10 0 1 1-8-9z"/><path fill="{c2}" d="M46 26 74 20v6l-28 6z"/>'],
    ['slug' => 'cart', 'name' => 'Cart', 'kind' => 'icon', 'tags' => ['shop', 'retail', 'store', 'ecommerce'], 'industries' => ['retail', 'internet-web', 'food-beverages', 'fashion-apparel'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" d="M6 14h14l10 46h48l10-32H30l-2-8h70L84 68H24L14 22H6z"/><circle fill="{c2}" cx="34" cy="80" r="7"/><circle fill="{c2}" cx="72" cy="80" r="7"/>'],
    ['slug' => 'hanger', 'name' => 'Hanger', 'kind' => 'icon', 'tags' => ['fashion', 'clothing', 'boutique'], 'industries' => ['fashion-apparel', 'retail', 'cleaning-services'], 'styles' => ['pictorial', 'minimal', 'luxury'],
        'svg' => '<path fill="none" stroke="{c1}" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" d="M40 26a10 10 0 1 1 14 9c-3 1-4 4-4 7v4L10 72c-3 2-2 6 2 6h76c4 0 5-4 2-6L50 46"/>'],
    ['slug' => 'gem', 'name' => 'Gem', 'kind' => 'icon', 'tags' => ['luxury', 'jewelry', 'premium', 'value'], 'industries' => ['cosmetics-jewelry', 'fashion-apparel', 'events', 'retail'], 'styles' => ['pictorial', 'luxury', 'modern'],
        'svg' => '<path fill="{c1}" d="M26 16h48l20 24-44 48L6 40z"/><path fill="{c2}" d="M6 40h88L74 16l-8 24L50 16 34 40 26 16z" opacity=".55"/>'],
    ['slug' => 'crown', 'name' => 'Crown', 'kind' => 'icon', 'tags' => ['luxury', 'royal', 'premium', 'leader'], 'industries' => ['cosmetics-jewelry', 'fashion-apparel', 'spa-salon', 'events', 'games'], 'styles' => ['pictorial', 'luxury', 'emblem'],
        'svg' => '<path fill="{c1}" d="M10 30 30 50 50 18l20 32 20-20-8 48H18z"/><rect fill="{c2}" x="18" y="82" width="64" height="8" rx="2"/><circle fill="{c2}" cx="50" cy="18" r="5"/><circle fill="{c2}" cx="10" cy="30" r="5"/><circle fill="{c2}" cx="90" cy="30" r="5"/>'],
    ['slug' => 'lotus', 'name' => 'Lotus', 'kind' => 'icon', 'tags' => ['wellness', 'yoga', 'calm', 'beauty'], 'industries' => ['spa-salon', 'nutrition-life-style', 'cosmetics-jewelry', 'healthcare-physician', 'church-religious'], 'styles' => ['pictorial', 'luxury', 'minimal'],
        'svg' => '<path fill="{c1}" d="M50 16c10 10 14 24 14 36S58 74 50 80c-8-6-14-16-14-28s4-26 14-36z"/><path fill="{c2}" d="M50 80c-16 0-34-10-40-30 14 0 28 6 34 18zM50 80c16 0 34-10 40-30-14 0-28 6-34 18z"/>'],
    ['slug' => 'rocket', 'name' => 'Rocket', 'kind' => 'icon', 'tags' => ['startup', 'launch', 'growth', 'tech'], 'industries' => ['technology', 'internet-web', 'business-consulting', 'games', 'children'], 'styles' => ['pictorial', 'playful', 'modern'],
        'svg' => '<path fill="{c1}" d="M50 6c14 12 20 28 20 46v18H30V52c0-18 6-34 20-46z"/><circle fill="{c2}" cx="50" cy="40" r="8"/><path fill="{c2}" d="M30 56 16 70v12l14-6zM70 56l14 14v12l-14-6zM40 74h20l-4 18h-12z"/>'],
    ['slug' => 'brush', 'name' => 'Brush stroke', 'kind' => 'icon', 'tags' => ['art', 'creative', 'design', 'paint'], 'industries' => ['art-photography', 'design-creative-services', 'printing-publishing', 'furniture-interior', 'children'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<path fill="{c1}" d="M86 8c4 4-26 40-36 48l-8-8C50 38 82 4 86 8z"/><path fill="{c2}" d="M38 52l10 10c-2 14-14 26-36 24 8-6 6-14 10-22 3-7 9-11 16-12z"/>'],
    ['slug' => 'pen-nib', 'name' => 'Pen nib', 'kind' => 'icon', 'tags' => ['writing', 'design', 'legal', 'publishing'], 'industries' => ['printing-publishing', 'design-creative-services', 'attorney-legal', 'magazine', 'education'], 'styles' => ['pictorial', 'classic', 'minimal'],
        'svg' => '<path fill="{c1}" fill-rule="evenodd" d="M50 8 76 46 58 92H42L24 46zm0 34a6 6 0 1 0 0 12 6 6 0 0 0 0-12z"/><path fill="{c2}" d="M48 56h4v36h-4z"/>'],
    ['slug' => 'controller', 'name' => 'Game controller', 'kind' => 'icon', 'tags' => ['games', 'play', 'esports'], 'industries' => ['games', 'entertainment-media', 'children'], 'styles' => ['pictorial', 'playful', 'bold'],
        'svg' => '<path fill="{c1}" d="M26 30h48c12 0 18 10 20 24 2 16-2 26-10 26-6 0-10-6-14-12H30c-4 6-8 12-14 12-8 0-12-10-10-26 2-14 8-24 20-24z"/><path fill="{c2}" d="M26 44h6v6h6v6h-6v6h-6v-6h-6v-6h6z"/><circle fill="{c2}" cx="68" cy="46" r="4"/><circle fill="{c2}" cx="76" cy="54" r="4"/>'],
    ['slug' => 'truck', 'name' => 'Delivery truck', 'kind' => 'icon', 'tags' => ['logistics', 'delivery', 'transport', 'moving'], 'industries' => ['logistics-transportation', 'retail', 'construction', 'services'], 'styles' => ['pictorial'],
        'svg' => '<path fill="{c1}" d="M6 22h54v46H6zM62 36h18l14 16v16H62z"/><circle fill="{c2}" cx="24" cy="74" r="9"/><circle fill="{c2}" cx="76" cy="74" r="9"/>'],
    ['slug' => 'hammer', 'name' => 'Hammer', 'kind' => 'icon', 'tags' => ['build', 'construction', 'tools', 'craft'], 'industries' => ['construction', 'furniture-interior', 'industrial', 'services'], 'styles' => ['pictorial', 'bold'],
        'svg' => '<path fill="{c1}" d="M30 12h30l10 10-6 6-8-6H50v12l-14 0V22H24z"/><path fill="{c2}" d="M38 34h10v54H38z"/>'],
    ['slug' => 'cross', 'name' => 'Faith cross', 'kind' => 'icon', 'tags' => ['faith', 'church', 'community'], 'industries' => ['church-religious', 'community-foundations'], 'styles' => ['pictorial', 'classic', 'minimal'],
        'svg' => '<path fill="{c1}" d="M44 8h12v22h18v12H56v50H44V42H26V30h18z"/>'],
    ['slug' => 'ball', 'name' => 'Sports ball', 'kind' => 'icon', 'tags' => ['sport', 'team', 'play'], 'industries' => ['sports', 'fitness-physical-training', 'children', 'events'], 'styles' => ['pictorial', 'bold'],
        'svg' => '<circle fill="{c1}" cx="50" cy="50" r="40"/><path fill="none" stroke="{c2}" stroke-width="5" d="M14 36c14 8 22 22 22 42M86 36c-14 8-22 22-22 42M24 20c16 10 36 10 52 0"/>'],
    ['slug' => 'balloon', 'name' => 'Balloons', 'kind' => 'icon', 'tags' => ['party', 'celebration', 'kids', 'events'], 'industries' => ['events', 'children', 'family', 'entertainment-media'], 'styles' => ['pictorial', 'playful'],
        'svg' => '<ellipse fill="{c1}" cx="36" cy="34" rx="20" ry="24"/><ellipse fill="{c2}" cx="64" cy="40" rx="18" ry="22"/><path fill="none" stroke="{c1}" stroke-width="3" d="M36 58c4 10-6 18 6 32M64 62c-4 10 6 16-4 28"/>'],
    ['slug' => 'star', 'name' => 'Star', 'kind' => 'icon', 'tags' => ['excellence', 'quality', 'events', 'entertainment'], 'industries' => ['entertainment-media', 'events', 'children', 'sports', 'magazine'], 'styles' => ['pictorial', 'playful', 'bold'],
        'svg' => '<path fill="{c1}" d="'.$poly(5, 42, 18).'"/>'],
    ['slug' => 'compass', 'name' => 'Compass', 'kind' => 'icon', 'tags' => ['direction', 'travel', 'guidance', 'adventure'], 'industries' => ['travel-hospitality', 'adventure-outdoor', 'business-consulting', 'aviation-marine'], 'styles' => ['pictorial', 'emblem', 'vintage'],
        'svg' => '<circle fill="none" stroke="{c1}" stroke-width="6" cx="50" cy="50" r="38"/><path fill="{c1}" d="M50 18 58 50H42z"/><path fill="{c2}" d="M50 82 42 50h16z"/>'],

    // ---------- Abstract marks ----------
    ['slug' => 'orbit', 'name' => 'Orbit', 'kind' => 'abstract', 'tags' => ['global', 'tech', 'motion', 'space'], 'industries' => ['technology', 'communications', 'internet-web', 'computer-networking'], 'styles' => ['abstract', 'modern'],
        'svg' => '<circle fill="{c1}" cx="50" cy="50" r="18"/><ellipse fill="none" stroke="{c2}" stroke-width="6" cx="50" cy="50" rx="42" ry="16" transform="rotate(-30 50 50)"/><circle fill="{c2}" cx="84" cy="30" r="6"/>'],
    ['slug' => 'interlock', 'name' => 'Interlocking rings', 'kind' => 'abstract', 'tags' => ['partnership', 'community', 'unity'], 'industries' => ['business-consulting', 'community-foundations', 'staffing-recruiting', 'dating', 'insurance'], 'styles' => ['abstract', 'corporate'],
        'svg' => '<circle fill="none" stroke="{c1}" stroke-width="9" cx="38" cy="50" r="24"/><circle fill="none" stroke="{c2}" stroke-width="9" cx="62" cy="50" r="24"/>'],
    ['slug' => 'chevrons', 'name' => 'Chevrons', 'kind' => 'abstract', 'tags' => ['forward', 'progress', 'speed'], 'industries' => ['logistics-transportation', 'sports', 'fitness-physical-training', 'business-consulting', 'automotive'], 'styles' => ['abstract', 'bold', 'modern'],
        'svg' => '<path fill="{c1}" d="M14 18h20l26 32-26 32H14l26-32z"/><path fill="{c2}" d="M46 18h20l26 32-26 32H46l26-32z"/>'],
    ['slug' => 'prism', 'name' => 'Prism', 'kind' => 'abstract', 'tags' => ['innovation', 'clarity', 'tech'], 'industries' => ['technology', 'design-creative-services', 'pharmaceutical-bio-tech', 'internet-web'], 'styles' => ['abstract', 'modern', 'minimal'],
        'svg' => '<path fill="{c1}" d="M50 8 90 80H10z"/><path fill="{c2}" d="M50 8v72h40z" opacity=".75"/>'],
    ['slug' => 'blocks', 'name' => 'Blocks', 'kind' => 'abstract', 'tags' => ['build', 'structure', 'modular'], 'industries' => ['construction', 'technology', 'education', 'children', 'industrial'], 'styles' => ['abstract', 'modern', 'corporate'],
        'svg' => '<rect fill="{c1}" x="12" y="12" width="34" height="34" rx="6"/><rect fill="{c2}" x="54" y="12" width="34" height="34" rx="17"/><rect fill="{c2}" x="12" y="54" width="34" height="34" rx="17"/><rect fill="{c1}" x="54" y="54" width="34" height="34" rx="6"/>'],
    ['slug' => 'spark', 'name' => 'Spark', 'kind' => 'abstract', 'tags' => ['energy', 'creative', 'shine', 'new'], 'industries' => ['design-creative-services', 'cleaning-services', 'cosmetics-jewelry', 'events', 'entertainment-media'], 'styles' => ['abstract', 'minimal', 'modern'],
        'svg' => '<path fill="{c1}" d="M50 6c4 26 18 40 44 44-26 4-40 18-44 44-4-26-18-40-44-44 26-4 40-18 44-44z"/><path fill="{c2}" d="M80 8c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12 7-1 11-5 12-12z"/>'],
    ['slug' => 'burst', 'name' => 'Burst', 'kind' => 'abstract', 'tags' => ['energy', 'bold', 'pop'], 'industries' => ['entertainment-media', 'events', 'food-beverages', 'retail'], 'styles' => ['abstract', 'playful', 'bold'],
        'svg' => '<path fill="{c1}" d="'.$poly(12, 44, 32, -90).'"/><circle fill="{c2}" cx="50" cy="50" r="18"/>'],
    ['slug' => 'petals', 'name' => 'Petals', 'kind' => 'abstract', 'tags' => ['growth', 'beauty', 'community', 'harmony'], 'industries' => ['spa-salon', 'cosmetics-jewelry', 'community-foundations', 'eco-friendly-green', 'family'], 'styles' => ['abstract', 'playful', 'luxury'],
        'svg' => $petals(6, 40, 11)],
    ['slug' => 'swoosh', 'name' => 'Swoosh', 'kind' => 'abstract', 'tags' => ['motion', 'speed', 'dynamic'], 'industries' => ['sports', 'fitness-physical-training', 'logistics-transportation', 'automotive', 'aviation-marine'], 'styles' => ['abstract', 'modern'],
        'svg' => '<path fill="{c1}" d="M8 70C30 72 64 54 92 22 74 64 40 86 8 70z"/><path fill="{c2}" d="M8 58C28 58 52 46 70 28 58 52 34 66 8 58z"/>'],
    ['slug' => 'hex-cube', 'name' => 'Cube', 'kind' => 'abstract', 'tags' => ['tech', 'structure', 'logistics', 'product'], 'industries' => ['logistics-transportation', 'technology', 'industrial', 'construction', 'retail'], 'styles' => ['abstract', 'modern', 'corporate'],
        'svg' => '<path fill="{c1}" d="M50 8 88 30v40L50 92z"/><path fill="{c2}" d="M50 8 12 30v40l38 22z"/><path fill="{c1}" d="M50 8 88 30 50 52 12 30z" opacity=".6"/>'],
    ['slug' => 'spiral-dots', 'name' => 'Dot ring', 'kind' => 'abstract', 'tags' => ['community', 'network', 'data'], 'industries' => ['communications', 'community-foundations', 'computer-networking', 'staffing-recruiting'], 'styles' => ['abstract', 'modern', 'minimal'],
        'svg' => (function () {
            $o = '';
            for ($i = 0; $i < 10; $i++) {
                $a = deg2rad($i * 36 - 90);
                $r = 4 + $i * 0.9;
                $o .= '<circle fill="'.($i % 3 === 0 ? '{c2}' : '{c1}').'" cx="'.round(50 + 34 * cos($a), 2).'" cy="'.round(50 + 34 * sin($a), 2).'" r="'.round($r, 1).'"/>';
            }

            return $o;
        })()],
    ['slug' => 'half-circles', 'name' => 'Split circle', 'kind' => 'abstract', 'tags' => ['balance', 'duality', 'minimal'], 'industries' => ['accounting-finance', 'business-consulting', 'attorney-legal', 'design-creative-services'], 'styles' => ['abstract', 'minimal', 'luxury'],
        'svg' => '<path fill="{c1}" d="M50 10a40 40 0 0 0 0 80z"/><path fill="{c2}" d="M56 10a40 40 0 0 1 0 80z"/>'],

    // ---------- Monogram containers ----------
    ['slug' => 'ct-circle', 'name' => 'Circle', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'emblem'],
        'svg' => '<circle fill="{c1}" cx="50" cy="50" r="46"/>'],
    ['slug' => 'ct-ring', 'name' => 'Ring', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'emblem', 'luxury'],
        'svg' => '<circle fill="none" stroke="{c1}" stroke-width="5" cx="50" cy="50" r="44"/><circle fill="none" stroke="{c2}" stroke-width="1.5" cx="50" cy="50" r="37"/>'],
    ['slug' => 'ct-hexagon', 'name' => 'Hexagon', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'modern', 'corporate'],
        'svg' => '<path fill="{c1}" d="M50 4 90 27v46L50 96 10 73V27z"/>'],
    ['slug' => 'ct-shield', 'name' => 'Shield', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'emblem', 'classic'],
        'svg' => '<path fill="{c1}" d="M50 4 12 16v30c0 24 16 40 38 50 22-10 38-26 38-50V16z"/>'],
    ['slug' => 'ct-square', 'name' => 'Rounded square', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'modern', 'minimal'],
        'svg' => '<rect fill="{c1}" x="6" y="6" width="88" height="88" rx="22"/>'],
    ['slug' => 'ct-diamond', 'name' => 'Diamond', 'kind' => 'container', 'tags' => ['monogram'], 'industries' => [], 'styles' => ['lettermark', 'luxury', 'bold'],
        'svg' => '<rect fill="{c1}" x="18" y="18" width="64" height="64" rx="8" transform="rotate(45 50 50)"/>'],
];
