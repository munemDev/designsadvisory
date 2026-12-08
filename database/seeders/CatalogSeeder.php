<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageAddon;
use App\Models\PackageBundle;
use App\Models\PackageCategory;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Services and the package catalogue.
 *
 * Prices and features are taken from the reference pricing page audited on 2026-12-08
 * (docs/REFERENCE-AUDIT.md §6), which the brief designates as the provisional source of truth.
 * Every package is flagged needs_price_approval = true until the owner confirms it in Admin.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['logo-design', 'Custom Logo Design', 'logo', 'services.logo-design', 'Hand-crafted logos by professional designers', 'Tell us about your business and a dedicated designer creates original concepts for you to refine.', 'pen'],
            ['online-logo-maker', 'Online Logo Maker', 'maker', 'logo-maker.start', 'Generate, customise and download in minutes', 'Type your business name, pick a direction and customise real logo concepts in the browser.', 'wand'],
            ['branding', 'Branding Kits', 'branding', 'services.branding', 'Stationery, social and brand assets that match', 'Business cards, letterheads, social covers, signage and more — all built around your logo.', 'layers'],
            ['website-design', 'Website Design', 'website', 'services.website', 'Websites that turn visitors into customers', 'Static, dynamic, e-commerce and portal websites designed and built by one team.', 'browser'],
            ['logo-animation', 'Logo Animation', 'animation', 'services.logo-animation', 'Bring your mark to life in motion', 'Short HD animations for video intros, social posts and presentations.', 'play'],
            ['video-animation', 'Video Animation', 'generic', null, 'Explainers that make your offer clear', '2D character, motion graphics, whiteboard, 3D and kinetic typography videos.', 'film'],
            ['business-stationery', 'Business Stationery', 'generic', null, 'Print-ready cards, letterheads and envelopes', 'Consistent printed touchpoints designed from your logo and colours.', 'card'],
            ['social-media-design', 'Social Media Design', 'generic', null, 'Profile images, covers and post templates', 'A consistent look across every network your customers use.', 'share'],
            ['book-publishing', 'Book Publishing', 'generic', null, 'Writing, editing, design and publishing support', 'Ghostwriting, editing, cover design and marketplace publishing for authors.', 'book'],
            ['mobile-apps', 'Mobile Apps', 'generic', null, 'Mobile app design and development', 'From concept and UX to build and launch for iOS and Android.', 'phone'],
            ['amazon-marketing', 'Amazon Marketing', 'generic', null, 'Listings, A+ content and store design', 'Brand-aligned product listings and storefronts for marketplace sellers.', 'cart'],
        ];
        $serviceIds = [];
        foreach ($services as $i => [$slug, $name, $layout, $route, $tagline, $summary, $icon]) {
            $serviceIds[$slug] = Service::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'layout' => $layout, 'route_name' => $route, 'tagline' => $tagline, 'summary' => $summary,
                'icon' => $icon, 'sort_order' => $i, 'is_active' => true, 'show_in_nav' => true,
                'content' => $this->serviceContent($slug),
            ])->id;
        }

        $cat = fn (string $slug, string $name, string $kind, ?string $service, string $tagline, bool $home, int $order) => PackageCategory::updateOrCreate(['slug' => $slug], [
            'name' => $name, 'kind' => $kind, 'service_id' => $service ? $serviceIds[$service] : null, 'tagline' => $tagline,
            'show_on_home' => $home, 'is_active' => true, 'sort_order' => $order,
        ]);

        $logo = $cat('logo-packages', 'Logo Packages', 'standard', 'logo-design', 'Professional logo design, from first concepts to final files', true, 1);
        $promo = $cat('promotional-packages', 'Premium & Promotional', 'promo', 'logo-design', 'Complete identity packages with senior art direction', false, 2);
        $branding = $cat('branding-kits', 'Branding Kits', 'standard', 'branding', 'Everything your brand needs beyond the logo', true, 3);
        $web = $cat('website-packages', 'Website Packages', 'standard', 'website-design', 'Designed and developed websites for every stage', true, 4);
        $anim = $cat('animated-logo-packages', 'Animated Logos', 'standard', 'logo-animation', 'HD logo animations for video and social', true, 5);
        $b2 = $cat('bundles-2-in-1', '2-in-1 Bundles', 'bundle', null, 'Logo + branding kit', true, 6);
        $b3 = $cat('bundles-3-in-1', '3-in-1 Bundles', 'bundle', null, 'Logo + website + branding kit', true, 7);
        $video = $cat('video-animation-packages', 'Video Animation', 'standard', 'video-animation', '60-second animated explainer videos', false, 8);

        $vector = ['png', 'svg'];

        // ---------- Logo packages
        $this->pkg($logo, 'bronze-logo', 'Bronze', 4900, null, '48 hours', '3 revisions', ['2 logo concepts', '3 revisions', 'Web-resolution PNG (no high-res files)', '48-hour delivery'], 1, ['download_formats' => ['png'], 'png_width' => 800, 'concepts' => 2]);
        $this->pkg($logo, 'silver-logo', 'Silver', 9900, null, '48 hours', '6 revisions', ['4 logo concepts', '6 revisions', 'Custom logo', 'Vector PDF file', 'High-quality PNG + JPEG', '100% ownership', '48-hour delivery'], 2, ['download_formats' => $vector, 'png_width' => 2400, 'concepts' => 4]);
        $this->pkg($logo, 'gold-logo', 'Gold', 13900, null, '24–48 hours', 'Unlimited revisions', ['6 logo concepts', 'Unlimited revisions', 'Custom logo', 'Vector EPS & PDF files', 'High-quality PNG + JPEG', '100% ownership', '24–48 hour delivery'], 3, ['download_formats' => $vector, 'png_width' => 2400, 'concepts' => 6], featured: true, badge: 'Most popular');
        $this->pkg($logo, 'platinum-logo', 'Platinum', 18900, null, '24–48 hours', 'Unlimited revisions', ['Unlimited logo concepts', 'Unlimited revisions', 'Custom logo', 'Editable vector AI file', 'Vector EPS & PDF files', 'High-quality PNG + JPEG', '100% ownership', 'Business card design', '24–48 hour delivery'], 4, ['download_formats' => $vector, 'png_width' => 3200, 'concepts' => null]);

        // ---------- Promotional
        $this->pkg($promo, 'diamond-package', 'Diamond', 49900, null, null, 'Unlimited revisions', [
            ['Logo Design', '10 logo concepts'], ['Logo Design', 'Unlimited revisions'], ['Logo Design', 'AI, PDF, EPS, JPG & PNG files'], ['Logo Design', '100% ownership'],
            ['Business Stationery', '250 printed business cards'], ['Business Stationery', 'Business card design'], ['Business Stationery', 'Letterhead design'], ['Business Stationery', 'Envelope design'], ['Business Stationery', 'Social media cover designs'],
            ['Website', '1-page dynamic website'], ['Website', 'Cross-platform compatible'], ['Website', 'Responsive layout'], ['Website', 'UI effects'], ['Website', '5 stock photos'], ['Website', '100% ownership'],
        ], 1, ['download_formats' => $vector, 'png_width' => 3200], featured: true, badge: 'Special offer');
        $this->pkg($promo, 'award-winning-package', 'Award Winning', 39900, null, '24 hours', 'Unlimited revisions', [
            'Senior art director led', 'Unlimited logo concepts', 'Unlimited revisions', '100% ownership', '24-hour delivery', 'AI, PDF, EPS, JPG & PNG files',
            'Business card design', 'Flyer design', 'Font names, colour codes, black & white version', '2 social cover designs',
        ], 2, ['download_formats' => $vector, 'png_width' => 3200]);
        $this->pkg($promo, 'extensive-premium-package', 'Extensive Premium', 59900, null, '48 hours', 'Unlimited revisions', [
            'Senior art director led', 'Unlimited logo concepts', 'Unlimited revisions', 'Editable AI, vector PDF, vector EPS, JPG & PNG', '48-hour delivery', '100% ownership',
            'Logo presentation deck', 'Business card design', 'Letterhead design', 'Envelope design', 'Email signature', 'Invoice design', 'Flyer design', 'Bag design',
            'Fax template', '4 social media covers', 'T-shirt design (front & back)', 'Web banner design', 'Signage design', 'Car sticker design', 'Black & white version', 'Editable fonts & colour codes',
        ], 3, ['download_formats' => $vector, 'png_width' => 3200]);

        // ---------- Animated logos
        $this->pkg($anim, 'bronze-animated-logo', 'Bronze', 29900, null, '72 hours', null, ['Up to 4 seconds', 'HD 1920 × 1080', '72-hour delivery', 'Dedicated logo animator', 'Template-based logo animation', 'Royalty-free background & SFX'], 1, ['duration' => '4s', 'resolution' => '1920×1080', 'samples' => []]);
        $this->pkg($anim, 'silver-animated-logo', 'Silver', 39900, null, '72 hours', null, ['Up to 8 seconds', 'HD 1920 × 1080', '72-hour delivery', 'Dedicated logo animator', 'Custom text-based animation', 'Royalty-free background & SFX'], 2, ['duration' => '8s', 'resolution' => '1920×1080', 'samples' => []], featured: true);
        $this->pkg($anim, 'gold-animated-logo', 'Gold', 49900, null, '72 hours', null, ['Up to 10 seconds', 'HD 1920 × 1080', '72-hour delivery', 'Dedicated logo animator', 'Tagline voice-over', 'Custom motion-graphic animation', 'Royalty-free background & SFX'], 3, ['duration' => '10s', 'resolution' => '1920×1080', 'samples' => []]);
        $this->pkg($anim, 'platinum-animated-logo', 'Platinum', 89900, null, '72 hours', null, ['Up to 20 seconds', 'HD 1920 × 1080', '72-hour delivery', 'Dedicated logo animator', 'Custom animation with 3D element effects', 'Royalty-free background & SFX'], 4, ['duration' => '20s', 'resolution' => '1920×1080', 'samples' => []]);

        // ---------- Branding kits
        $kit = [];
        $kit['basic'] = $this->pkg($branding, 'basic-branding-kit', 'Basic', 5900, null, null, null, ['Business card', 'Letterhead', 'Envelope'], 1);
        $kit['startup'] = $this->pkg($branding, 'startup-branding-kit', 'Startup', 9900, null, null, null, ['Business card', 'Letterhead', 'Envelope', 'Email signature', '2 social covers'], 2);
        $kit['pro'] = $this->pkg($branding, 'pro-branding-kit', 'Pro', 14900, null, null, null, ['Business card', 'Letterhead', 'Envelope', 'Email signature', '2 social covers', 'T-shirt design', 'Web banner'], 3, featured: true);
        $kit['corporate'] = $this->pkg($branding, 'corporate-branding-kit', 'Corporate', 19900, null, null, null, ['Business card', 'Letterhead', 'Envelope', 'Email signature', '4 social covers', 'T-shirt design', 'Signage design', 'Car sticker design', 'Web banner'], 4);
        $kit['ultimate'] = $this->pkg($branding, 'ultimate-branding-kit', 'Ultimate', 49900, null, null, null, ['Social covers', 'Business card', 'Letterhead', 'MS Word letterhead', 'Invoice design', 'Flyer design', 'Bag design', 'Car stickers', 'Email signature', 'Envelope design', 'Fax template', 'Favicon design', 'Presentation template', 'Signage design', 'T-shirt design', 'Website banner'], 5);

        // ---------- Websites
        $w = [];
        $w['static'] = $this->pkg($web, 'static-website', 'Static', 69900, null, null, null, ['5-page static website', 'Slider banner', 'W3C-valid HTML', 'UI design', '3 banner designs', 'Favicon', 'SEO-friendly design'], 1);
        $w['dynamic'] = $this->pkg($web, 'dynamic-website', 'Dynamic', 119900, null, null, null, ['5-page dynamic website', 'Content management', 'Slider banner', 'W3C-valid HTML', 'Web design & UI', '10 stock images', '5 banner designs', 'Advanced UI effects', 'SEO-friendly design & sitemap', 'Social media integration (4 platforms)'], 2, featured: true);
        $w['ecommerce'] = $this->pkg($web, 'ecommerce-website', 'E-Commerce', 169900, null, null, null, ['Unlimited pages', 'Admin panel', 'Mobile-responsive layout', 'Cart integration', 'Payment module integration', 'Inventory management', '50 products & up to 10 categories', 'Product search & reviews', '15 stock images', '8 banner designs', 'Favicon', 'SEO-friendly design & sitemap', 'Analytics integration', 'Social media integration (4 platforms)'], 3);
        $w['portal'] = $this->pkg($web, 'portal-website', 'Portal', 299900, null, null, null, ['One of: job portal, professional or social network, media, real estate, medical, news or enterprise portal', 'Client / user dashboard', 'Custom coding', 'Module-wise architecture', 'Extensive admin panel', 'Complete deployment'], 4, ['quote_required' => true], starting: true);

        // ---------- Bundles (compare-at = sum of parts shown on reference)
        $bundles2 = [
            ['basic-bundle-2-in-1', 'Basic Bundle', 8900, 10800, [['Bronze logo', 4900, 'bronze-logo'], ['Basic branding kit', 5900, 'basic-branding-kit']], ['png']],
            ['pro-bundle-2-in-1', 'Pro Bundle', 21900, 24800, [['Silver logo', 9900, 'silver-logo'], ['Pro branding kit', 14900, 'pro-branding-kit']], $vector],
            ['corporate-bundle-2-in-1', 'Corporate Bundle', 29900, 33800, [['Gold logo', 13900, 'gold-logo'], ['Corporate branding kit', 19900, 'corporate-branding-kit']], $vector],
            ['ultimate-bundle-2-in-1', 'Ultimate Bundle', 59900, 66800, [['Platinum logo', 18900, 'platinum-logo'], ['Ultimate branding kit', 49900, 'ultimate-branding-kit']], $vector],
        ];
        $bundles3 = [
            ['basic-bundle-3-in-1', 'Basic Bundle', 49900, 55700, [['Single-page website', 39900, null], ['Silver logo', 9900, 'silver-logo'], ['Basic branding kit', 5900, 'basic-branding-kit']], $vector],
            ['pro-bundle-3-in-1', 'Pro Bundle', 99900, 108700, [['Static website', 69900, 'static-website'], ['Platinum logo', 18900, 'platinum-logo'], ['Corporate branding kit', 19900, 'corporate-branding-kit']], $vector],
            ['corporate-bundle-3-in-1', 'Corporate Bundle', 149900, 158700, [['CMS (dynamic) website', 119900, 'dynamic-website'], ['Platinum logo', 18900, 'platinum-logo'], ['Corporate branding kit', 19900, 'corporate-branding-kit']], $vector],
            ['ultimate-bundle-3-in-1', 'Ultimate Bundle', 199900, 238700, [['E-commerce website', 169900, 'ecommerce-website'], ['Platinum logo', 18900, 'platinum-logo'], ['Ultimate branding kit', 49900, 'ultimate-branding-kit']], $vector],
        ];
        foreach ([[$b2, $bundles2], [$b3, $bundles3]] as [$category, $list]) {
            foreach ($list as $i => [$slug, $name, $price, $compare, $parts, $formats]) {
                $p = $this->pkg($category, $slug, $name, $price, $compare, null, null, array_map(fn ($x) => $x[0], $parts), $i + 1, ['download_formats' => $formats, 'png_width' => 2400], featured: $i === 2);
                PackageBundle::where('bundle_package_id', $p->id)->delete();
                foreach ($parts as $j => [$label, $value, $component]) {
                    PackageBundle::create([
                        'bundle_package_id' => $p->id, 'label' => $label, 'value_cents' => $value, 'sort_order' => $j,
                        'component_package_id' => $component ? Package::where('slug', $component)->value('id') : null,
                    ]);
                }
            }
        }

        // ---------- Video animation (from the reference video animation page)
        $this->pkg($video, 'bronze-animated-video', 'Bronze', 49900, null, '4 weeks', '3 rounds per phase', ['60 seconds', 'Custom script writing', 'Detailed storyboard', 'Professional voice-over', 'Royalty-free background & SFX', 'HD 720p delivery', '100% ownership'], 1);
        $this->pkg($video, 'silver-animated-video', 'Silver', 79900, null, '3 weeks', '3 rounds per phase', ['60 seconds', 'Custom script writing', 'Storyboarding', 'Detailed illustrations', 'Professional voice-over', 'Royalty-free background & SFX', 'HD 720p delivery', '100% ownership'], 2, featured: true);
        $this->pkg($video, 'gold-animated-video', 'Gold', 99900, null, null, '3 rounds per phase', ['60 seconds', 'Custom script writing', 'Storyboarding', 'Detailed illustrations', 'Professional voice-over', 'Royalty-free background & SFX', '100% ownership'], 3);
        $this->pkg($video, 'platinum-animated-video', 'Platinum', 149900, null, null, '3 rounds per phase', ['60 seconds', 'Custom script writing', 'Storyboarding', 'Detailed illustrations', 'Professional voice-over', 'Royalty-free background & SFX', '100% ownership'], 4);

        // ---------- Add-ons. Only items with a price published on the reference are active;
        // the rest are created inactive (price 0) so the owner can set a price before enabling.
        $addons = [
            ['addon-basic-branding-kit', 'Basic branding kit', 'Business card, letterhead and envelope designed to match your logo.', 5900, true],
            ['addon-startup-branding-kit', 'Startup branding kit', 'Adds email signature and 2 social media covers to the basic kit.', 9900, true],
            ['addon-bronze-animated-logo', 'Animated logo (up to 4s)', 'HD template-based animation of your new logo.', 29900, true],
            ['addon-static-website', '5-page static website', 'Designed and coded website using your new identity.', 69900, true],
            ['addon-social-media-covers', 'Social media covers', 'Cover images sized for the networks you use.', 0, false],
            ['addon-priority-delivery', 'Priority delivery', 'Move your project to the front of the queue.', 0, false],
            ['addon-promotional-collateral', 'Promotional collateral', 'Flyers, brochures or banners.', 0, false],
        ];
        foreach ($addons as $i => [$slug, $name, $desc, $price, $active]) {
            PackageAddon::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $desc, 'price_cents' => $price, 'is_active' => $active, 'needs_price_approval' => true, 'sort_order' => $i]);
        }
    }

    private function pkg(PackageCategory $cat, string $slug, string $name, int $price, ?int $compare, ?string $delivery, ?string $revisions, array $features, int $order, array $meta = [], bool $featured = false, ?string $badge = null, bool $starting = false): Package
    {
        $p = Package::updateOrCreate(['slug' => $slug], [
            'package_category_id' => $cat->id, 'name' => $name, 'price_cents' => $price, 'compare_at_cents' => $compare,
            'price_is_starting' => $starting, 'delivery_time' => $delivery, 'revisions' => $revisions, 'is_featured' => $featured,
            'badge' => $badge, 'meta' => $meta ?: null, 'is_active' => true, 'needs_price_approval' => true, 'sort_order' => $order,
        ]);
        $p->features()->delete();
        foreach ($features as $i => $f) {
            [$group, $label] = is_array($f) ? $f : [null, $f];
            $p->features()->create(['label' => $label, 'group' => $group, 'sort_order' => $i, 'is_highlight' => $i < 3]);
        }

        return $p;
    }

    /** Structured, original copy for service pages. */
    private function serviceContent(string $slug): array
    {
        return match ($slug) {
            'video-animation' => [
                'hero' => 'Explainer videos that make your offer obvious in 60 seconds.',
                'types' => ['2D character animation', '2D motion graphics', 'Video explainers', 'Whiteboard animation', '3D animation', 'Kinetic typography'],
                'process' => ['Briefing', 'Scripting', 'Storyboard', 'Voice-over', 'Animation', 'Sign-off'],
                'package_category' => 'video-animation-packages',
            ],
            'business-stationery' => [
                'hero' => 'Printed touchpoints that look as considered as your logo.',
                'types' => ['Business cards', 'Letterheads', 'Envelopes', 'Invoices', 'Email signatures', 'Presentation templates'],
                'process' => ['Share your logo & details', 'Layout concepts', 'Revisions', 'Print-ready files'],
                'package_category' => 'branding-kits',
            ],
            'social-media-design' => [
                'hero' => 'Look like the same brand on every feed.',
                'types' => ['Profile images', 'Cover & header images', 'Post templates', 'Story templates', 'Ad creatives', 'Highlight icons'],
                'process' => ['Channel audit', 'Template design', 'Revisions', 'Editable files'],
                'package_category' => 'branding-kits',
            ],
            'book-publishing' => [
                'hero' => 'From first draft to a published book.',
                'types' => ['Ghostwriting', 'Editing & proofreading', 'Cover design', 'Formatting & layout', 'Marketplace publishing', 'Book promotion'],
                'process' => ['Consultation', 'Outline', 'Writing & editing', 'Design & formatting', 'Publishing'],
                'package_category' => null,
            ],
            'mobile-apps' => [
                'hero' => 'Mobile apps with a brand-first user experience.',
                'types' => ['Taxi & transport apps', 'Food delivery apps', 'Education apps', 'Retail & fashion apps', 'Booking apps', 'Internal business tools'],
                'process' => ['Discovery', 'UX & wireframes', 'UI design', 'Development', 'Testing', 'Launch'],
                'package_category' => null,
            ],
            'amazon-marketing' => [
                'hero' => 'Marketplace listings that look and sell like a brand.',
                'types' => ['Listing optimisation', 'A+ content design', 'Brand storefront', 'Product photography direction', 'Sponsored ads creative', 'Packaging inserts'],
                'process' => ['Account review', 'Keyword & competitor research', 'Creative production', 'Launch', 'Reporting'],
                'package_category' => null,
            ],
            default => [],
        };
    }
}
