<?php

namespace Database\Seeders;

use App\Models\ColorPalette;
use App\Models\Industry;
use App\Models\LogoCategory;
use App\Models\LogoFont;
use App\Models\LogoSymbol;
use App\Models\LogoTemplate;
use App\Services\LogoMaker\EngineAssets;
use App\Support\SvgSanitizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LogoEngineSeeder extends Seeder
{
    /** Industry list observed on the reference logo-engine form (plain factual taxonomy). */
    public const INDUSTRIES = [
        'Accounting & Finance', 'Adventure & Outdoor', 'Agriculture & Farming', 'Art & Photography', 'Attorney & Legal', 'Automotive',
        'Aviation & Marine', 'Business & Consulting', 'Children', 'Church & Religious', 'Cleaning Services', 'Communications',
        'Community & Foundations', 'Computer & Networking', 'Construction', 'Cosmetics & Jewelry', 'Dating', 'Dental',
        'Design & Creative Services', 'Eco-Friendly/Green', 'Education', 'Entertainment & Media', 'Events', 'Family',
        'Fashion & Apparel', 'Fitness & Physical Training', 'Food & Beverages', 'Furniture & Interior', 'Games',
        'Healthcare & Physician', 'General', 'Illustrative', 'Industrial', 'Internet & Web', 'Insurance', 'Landscaping & Yard Care',
        'Logistics & Transportation', 'Magazine', 'Mortgage & Real Estate', 'Nutrition & Life Style', 'Pets & Animals',
        'Pharmaceutical & Bio Tech', 'Politics', 'Pool & Hot Tubs', 'Printing & Publishing', 'Restaurant', 'Retail', 'Security',
        'Services', 'Spa & Salon', 'Sports', 'Staffing & Recruiting', 'Technology', 'Travel & Hospitality',
    ];

    public const STYLES = [
        ['wordmark', 'Wordmark', 'Your business name, set in distinctive type.', 'A wordmark relies on typography alone. It works best for short, memorable names and gives you maximum name recognition.'],
        ['lettermark', 'Lettermark', 'Initials or a monogram inside a shape.', 'Lettermarks condense a long name into initials. They scale down beautifully for app icons, favicons and social avatars.'],
        ['abstract', 'Abstract', 'A geometric mark that carries a feeling.', 'Abstract marks use shape and colour to suggest an idea — motion, balance, growth — without depicting a literal object.'],
        ['pictorial', 'Pictorial', 'A recognisable icon that tells your story.', 'Pictorial marks use a literal symbol connected to what you do, which makes your business easy to understand at a glance.'],
        ['combination', 'Combination', 'Icon and name working together.', 'The most flexible option: a symbol paired with your name, which can later be separated for small spaces.'],
        ['mascot', 'Mascot', 'A character-led, friendly identity.', 'Mascot logos bring personality and warmth. Ideal for food, kids, sports and community brands. Fully custom mascots are drawn by our designers.'],
        ['emblem', 'Emblem', 'Name and symbol inside a badge.', 'Emblems enclose the brand in a seal or crest. They feel established and work well on signage, packaging and merchandise.'],
        ['minimal', 'Minimal', 'Pared back, plenty of breathing room.', 'Minimal logos remove everything that is not essential, giving a calm, confident and modern impression.'],
        ['luxury', 'Luxury', 'Refined serif type and restrained colour.', 'Luxury identities use elegant typography, generous spacing and a limited palette — often black, ivory or metallic tones.'],
        ['modern', 'Modern', 'Clean geometry and contemporary type.', 'Modern logos favour geometric sans-serifs, crisp shapes and bold colour for brands that want to feel current.'],
    ];

    public const FONTS = [
        // slug, name, family, weight, category, personalities
        ['montserrat-bold', 'Montserrat Bold', 'Montserrat', 700, 'sans', ['modern', 'corporate', 'bold']],
        ['montserrat-regular', 'Montserrat Regular', 'Montserrat', 400, 'sans', ['modern', 'minimal']],
        ['poppins-semibold', 'Poppins', 'Poppins', 600, 'sans', ['modern', 'friendly']],
        ['raleway-medium', 'Raleway', 'Raleway', 500, 'sans', ['elegant', 'minimal']],
        ['nunito-extrabold', 'Nunito', 'Nunito', 800, 'sans', ['friendly', 'playful']],
        ['playfair-display-bold', 'Playfair Display', 'Playfair Display', 700, 'serif', ['luxury', 'classic', 'elegant']],
        ['lora-semibold', 'Lora', 'Lora', 600, 'serif', ['classic', 'friendly']],
        ['dm-serif-display', 'DM Serif Display', 'DM Serif Display', 400, 'serif', ['luxury', 'elegant']],
        ['cinzel-semibold', 'Cinzel', 'Cinzel', 600, 'serif', ['luxury', 'classic']],
        ['oswald-semibold', 'Oswald', 'Oswald', 600, 'display', ['bold', 'corporate']],
        ['bebas-neue', 'Bebas Neue', 'Bebas Neue', 400, 'display', ['bold', 'modern']],
        ['archivo-black', 'Archivo Black', 'Archivo Black', 400, 'display', ['bold', 'corporate']],
        ['abril-fatface', 'Abril Fatface', 'Abril Fatface', 400, 'display', ['bold', 'vintage', 'luxury']],
        ['righteous', 'Righteous', 'Righteous', 400, 'display', ['playful', 'bold']],
        ['space-grotesk-semibold', 'Space Grotesk', 'Space Grotesk', 600, 'modern', ['modern', 'minimal']],
        ['josefin-sans-semibold', 'Josefin Sans', 'Josefin Sans', 600, 'modern', ['elegant', 'vintage']],
        ['quicksand-semibold', 'Quicksand', 'Quicksand', 600, 'modern', ['friendly', 'playful', 'minimal']],
        ['comfortaa-bold', 'Comfortaa', 'Comfortaa', 700, 'modern', ['playful', 'friendly']],
        ['pacifico', 'Pacifico', 'Pacifico', 400, 'script', ['playful', 'friendly', 'vintage']],
        ['great-vibes', 'Great Vibes', 'Great Vibes', 400, 'script', ['luxury', 'elegant']],
    ];

    public const PALETTES = [
        // slug, name, family, primary, secondary, text, background, muted, personalities
        ['ocean-trust', 'Ocean Trust', 'blue', '#1F4FFF', '#00B2FF', '#0B1533', '#FFFFFF', '#5B6B8C', ['corporate', 'modern']],
        ['navy-gold', 'Navy & Gold', 'blue', '#14213D', '#FCA311', '#14213D', '#FFFFFF', '#6B7280', ['luxury', 'classic', 'corporate']],
        ['sky-mint', 'Sky & Mint', 'blue', '#3A86FF', '#06D6A0', '#0A2540', '#FFFFFF', '#55708F', ['modern', 'friendly']],
        ['fresh-leaf', 'Fresh Leaf', 'green', '#2BA84A', '#A7D129', '#16301E', '#FFFFFF', '#5B7363', ['friendly', 'playful']],
        ['forest', 'Forest', 'green', '#1B4332', '#52B788', '#081C15', '#F7FBF8', '#4F6B5D', ['classic', 'elegant']],
        ['teal-calm', 'Teal Calm', 'teal', '#0F9D9A', '#FFB703', '#073B3A', '#FFFFFF', '#4E7372', ['friendly', 'modern']],
        ['signal-red', 'Signal Red', 'red', '#E63946', '#1D3557', '#1D3557', '#FFFFFF', '#5C6B80', ['bold', 'modern']],
        ['cherry-cream', 'Cherry & Cream', 'red', '#B5172F', '#D9A441', '#2B0A0F', '#FFFBF3', '#7A5C55', ['vintage', 'classic']],
        ['sunset', 'Sunset', 'orange', '#FF6B35', '#F7C548', '#2D1E2F', '#FFFFFF', '#6E5A66', ['playful', 'friendly', 'bold']],
        ['terracotta', 'Terracotta', 'orange', '#C8553D', '#E0A458', '#3B2A23', '#FFF8F0', '#7C6658', ['vintage', 'friendly']],
        ['honey', 'Honey', 'yellow', '#F4B400', '#2B2D42', '#2B2D42', '#FFFDF5', '#6B6C7E', ['friendly', 'bold']],
        ['violet-pulse', 'Violet Pulse', 'purple', '#6C2BD9', '#FF5DA2', '#1A1033', '#FFFFFF', '#6A5F80', ['modern', 'playful']],
        ['plum-luxe', 'Plum Luxe', 'purple', '#4A1942', '#C9A227', '#2A0E26', '#FFFFFF', '#7A6676', ['luxury', 'elegant']],
        ['blush', 'Blush', 'pink', '#E75480', '#8E3B5B', '#3A1A27', '#FFFFFF', '#866673', ['elegant', 'playful']],
        ['monochrome', 'Monochrome', 'neutral', '#111111', '#777777', '#111111', '#FFFFFF', '#6B6B6B', ['minimal', 'modern', 'luxury']],
        ['black-gold', 'Black & Gold', 'neutral', '#0D0D0D', '#C9A227', '#0D0D0D', '#FFFFFF', '#6B6B6B', ['luxury', 'bold']],
        ['charcoal-sand', 'Charcoal & Sand', 'neutral', '#2F2F2F', '#B08D57', '#2F2F2F', '#FAF7F2', '#7A7268', ['elegant', 'vintage', 'classic']],
    ];

    public function run(): void
    {
        foreach (self::INDUSTRIES as $i => $name) {
            Industry::updateOrCreate(['slug' => Str::slug(str_replace(['/', '&'], ' ', $name))], ['name' => $name, 'sort_order' => $i]);
        }

        foreach (self::STYLES as $i => [$slug, $name, $summary, $desc]) {
            LogoCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'summary' => $summary, 'description' => $desc, 'sort_order' => $i, 'is_active' => true]);
        }

        foreach (require resource_path('logo-engine/symbols.php') as $s) {
            $svg = SvgSanitizer::sanitizeInner($s['svg']);
            if ($svg === null) {
                throw new \RuntimeException('Invalid symbol SVG: '.$s['slug']);
            }
            LogoSymbol::updateOrCreate(['slug' => $s['slug']], [
                'name' => $s['name'], 'kind' => $s['kind'], 'svg' => $svg, 'tags' => $s['tags'],
                'industries' => $s['industries'], 'styles' => $s['styles'], 'two_tone' => str_contains($svg, '{c2}'), 'is_active' => true,
            ]);
        }

        $metrics = json_decode((string) file_get_contents(resource_path('logo-engine/font-metrics.json')), true);
        foreach (self::FONTS as $i => [$slug, $name, $family, $weight, $cat, $pers]) {
            LogoFont::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'family' => $family, 'file' => $slug.'.woff2', 'weight' => $weight, 'category' => $cat,
                'personalities' => $pers, 'metrics' => $metrics[$slug] ?? null, 'sort_order' => $i, 'is_active' => true,
            ]);
        }

        foreach (self::PALETTES as $i => [$slug, $name, $family, $p, $s, $t, $bg, $muted, $pers]) {
            ColorPalette::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'family' => $family, 'personalities' => $pers, 'sort_order' => $i, 'is_active' => true,
                'colors' => ['primary' => $p, 'secondary' => $s, 'text' => $t, 'background' => $bg, 'muted' => $muted],
            ]);
        }

        foreach ([
            ['stacked', 'Stacked', ['pictorial', 'combination', 'abstract']],
            ['inline', 'Side by side', ['combination', 'modern']],
            ['badge', 'Badge', ['emblem', 'mascot']],
            ['wordmark', 'Wordmark', ['wordmark', 'minimal', 'luxury']],
        ] as [$layout, $name, $styles]) {
            LogoTemplate::updateOrCreate(['slug' => $layout], ['name' => $name, 'layout' => $layout, 'styles' => $styles, 'is_active' => true]);
        }

        EngineAssets::flush();
    }
}
