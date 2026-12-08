<?php

namespace App\Admin;

use App\Models\ColorPalette;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\LogoCategory;
use App\Models\LogoFont;
use App\Models\LogoSymbol;
use App\Models\Package;
use App\Models\PackageAddon;
use App\Models\PackageCategory;
use App\Models\Page;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\SeoMetadata;
use App\Models\Service;
use App\Models\Testimonial;

/**
 * Declarative definitions for the admin's CRUD screens (Admin\ResourceController).
 *
 * Field types: text, textarea, html, number, money (cents), select, checkbox, json, lines (array, one per line),
 * tags (array, comma separated), image (public upload), svg (sanitised markup), features (package features).
 */
final class ResourceRegistry
{
    public static function all(): array
    {
        $yes = ['type' => 'checkbox'];

        return [
            // ----------------------------------------------------------------- Content
            'portfolio' => [
                'model' => PortfolioItem::class, 'label' => 'Portfolio', 'singular' => 'portfolio item', 'gate' => 'manage-content', 'group' => 'Content',
                'columns' => ['image_path' => 'Image', 'title' => 'Title', 'portfolio_category_id' => 'Category', 'is_featured' => 'Featured', 'is_placeholder' => 'Placeholder', 'is_published' => 'Published'],
                'search' => ['title', 'client'], 'order' => ['sort_order', 'id'], 'with' => ['category'],
                'filters' => ['portfolio_category_id' => fn () => PortfolioCategory::pluck('name', 'id')->all()],
                'fields' => [
                    'title' => ['type' => 'text', 'rules' => 'required|string|max:160'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:180', 'help' => 'Leave blank to generate from the title.', 'unique' => true],
                    'portfolio_category_id' => ['type' => 'select', 'label' => 'Category', 'rules' => 'required|exists:portfolio_categories,id', 'options' => fn () => PortfolioCategory::orderBy('sort_order')->pluck('name', 'id')->all()],
                    'industry_id' => ['type' => 'select', 'label' => 'Industry', 'rules' => 'nullable|exists:industries,id', 'options' => fn () => Industry::orderBy('name')->pluck('name', 'id')->all()],
                    'client' => ['type' => 'text', 'rules' => 'nullable|string|max:160', 'help' => 'Only name real clients with written permission.'],
                    'summary' => ['type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                    'media_type' => ['type' => 'select', 'rules' => 'required|in:image,video', 'options' => ['image' => 'Image', 'video' => 'Video']],
                    'image_path' => ['type' => 'image', 'label' => 'Image', 'rules' => 'nullable', 'dir' => 'portfolio', 'required_on_create' => true],
                    'video_url' => ['type' => 'text', 'rules' => 'nullable|url|max:255', 'help' => 'YouTube or MP4 URL (for video items).'],
                    'alt' => ['type' => 'text', 'label' => 'Alt text', 'rules' => 'nullable|string|max:200'],
                    'tags' => ['type' => 'tags', 'rules' => 'nullable|string|max:300'],
                    'is_featured' => $yes + ['label' => 'Featured on home'],
                    'is_placeholder' => $yes + ['label' => 'Placeholder / demo artwork', 'help' => 'Placeholders are labelled on the site. Untick only for approved real work.'],
                    'is_published' => $yes + ['label' => 'Published', 'default' => true],
                    'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0|max:65000'],
                ],
            ],
            'portfolio-categories' => [
                'model' => PortfolioCategory::class, 'label' => 'Portfolio categories', 'singular' => 'category', 'gate' => 'manage-content', 'group' => 'Content',
                'columns' => ['name' => 'Name', 'slug' => 'Slug', 'is_active' => 'Active', 'sort_order' => 'Order'], 'order' => ['sort_order'],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:80', 'unique' => true],
                    'description' => ['type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'is_active' => $yes + ['default' => true], 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'testimonials' => [
                'model' => Testimonial::class, 'label' => 'Reviews & testimonials', 'singular' => 'testimonial', 'gate' => 'manage-content', 'group' => 'Content',
                'columns' => ['author_name' => 'Author', 'type' => 'Type', 'is_verified' => 'Verified', 'permission_on_file' => 'Permission', 'is_placeholder' => 'Placeholder', 'is_published' => 'Published'],
                'search' => ['author_name', 'company', 'quote'], 'order' => ['sort_order', 'id'],
                'notice' => 'Only publish genuine customer feedback with permission on file. In production, placeholders and unverified items are never shown.',
                'fields' => [
                    'type' => ['type' => 'select', 'rules' => 'required|in:text,video', 'options' => ['text' => 'Text review', 'video' => 'Video testimonial']],
                    'author_name' => ['type' => 'text', 'rules' => 'required|string|max:120'],
                    'author_title' => ['type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'company' => ['type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'quote' => ['type' => 'textarea', 'rules' => 'nullable|required_if:type,text|string|max:2000'],
                    'rating' => ['type' => 'select', 'rules' => 'nullable|integer|between:1,5', 'options' => [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']],
                    'source' => ['type' => 'text', 'rules' => 'nullable|string|max:30', 'help' => 'e.g. Trustpilot, Google, email'],
                    'source_url' => ['type' => 'text', 'rules' => 'nullable|url|max:255'],
                    'video_url' => ['type' => 'text', 'rules' => 'nullable|required_if:type,video|url|max:255'],
                    'photo_path' => ['type' => 'image', 'label' => 'Reviewer photo', 'rules' => 'nullable', 'dir' => 'testimonials', 'help' => 'Square photo of the real reviewer, used with their permission.'],
                    'poster_path' => ['type' => 'image', 'label' => 'Video poster', 'rules' => 'nullable', 'dir' => 'testimonials'],
                    'reviewed_at' => ['type' => 'date', 'rules' => 'nullable|date'],
                    'is_verified' => $yes + ['label' => 'Verified customer'],
                    'permission_on_file' => $yes + ['label' => 'Written permission on file'],
                    'is_placeholder' => $yes + ['label' => 'Placeholder (never shown in production)'],
                    'is_published' => $yes + ['label' => 'Published'],
                    'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'faqs' => [
                'model' => Faq::class, 'label' => 'FAQs', 'singular' => 'FAQ', 'gate' => 'manage-content', 'group' => 'Content',
                'columns' => ['question' => 'Question', 'group' => 'Group', 'is_published' => 'Published', 'sort_order' => 'Order'],
                'search' => ['question', 'answer'], 'order' => ['group', 'sort_order'], 'filters' => ['group' => fn () => Faq::GROUPS],
                'fields' => [
                    'group' => ['type' => 'select', 'rules' => 'required|in:'.implode(',', array_keys(Faq::GROUPS)), 'options' => Faq::GROUPS],
                    'question' => ['type' => 'text', 'rules' => 'required|string|max:255'],
                    'answer' => ['type' => 'html', 'rules' => 'required|string|max:5000', 'help' => 'Basic HTML allowed: p, a, strong, em, ul, ol, li.'],
                    'is_published' => $yes + ['default' => true], 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'pages' => [
                'model' => Page::class, 'label' => 'Legal pages', 'singular' => 'page', 'gate' => 'manage-content', 'group' => 'Content', 'no_create' => true, 'no_delete' => true,
                'columns' => ['title' => 'Title', 'slug' => 'Slug', 'needs_legal_review' => 'Needs legal review', 'is_published' => 'Published'],
                'notice' => 'These are starting templates, not legal advice. Have them reviewed by a qualified professional before launch. Tokens: {{brand}}, {{email}}, {{address}}, {{updated}}.',
                'fields' => [
                    'title' => ['type' => 'text', 'rules' => 'required|string|max:160'],
                    'body' => ['type' => 'html', 'rules' => 'required|string|max:100000', 'rows' => 24],
                    'needs_legal_review' => $yes + ['label' => 'Needs legal review (shows a notice to staff)'],
                    'is_published' => $yes,
                ],
            ],
            'services' => [
                'model' => Service::class, 'label' => 'Services', 'singular' => 'service', 'gate' => 'manage-content', 'group' => 'Content',
                'columns' => ['name' => 'Name', 'layout' => 'Layout', 'show_in_nav' => 'In menu', 'is_active' => 'Active', 'sort_order' => 'Order'], 'order' => ['sort_order'],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:80', 'unique' => true],
                    'tagline' => ['type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'summary' => ['type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                    'icon' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:40'],
                    'content' => ['type' => 'json', 'rules' => 'nullable|json', 'help' => 'Generic page content: {"hero": "...", "types": [], "process": [], "package_category": "slug"}'],
                    'show_in_nav' => $yes + ['default' => true], 'is_active' => $yes + ['default' => true],
                    'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'seo' => [
                'model' => SeoMetadata::class, 'label' => 'SEO overrides', 'singular' => 'SEO override', 'gate' => 'manage-settings', 'group' => 'Settings',
                'columns' => ['route_key' => 'Route', 'title' => 'Title', 'noindex' => 'Noindex'],
                'fields' => [
                    'route_key' => ['type' => 'text', 'rules' => 'required|string|max:120', 'unique' => true, 'help' => 'Route name, e.g. home, pricing, portfolio.index'],
                    'title' => ['type' => 'text', 'rules' => 'nullable|string|max:70'],
                    'description' => ['type' => 'textarea', 'rules' => 'nullable|string|max:320'],
                    'og_image' => ['type' => 'text', 'rules' => 'nullable|string|max:255', 'help' => 'Absolute URL or path under public/'],
                    'noindex' => $yes,
                ],
            ],

            // ----------------------------------------------------------------- Catalogue (admin only)
            'packages' => [
                'model' => Package::class, 'label' => 'Packages & prices', 'singular' => 'package', 'gate' => 'manage-catalog', 'group' => 'Catalogue',
                'columns' => ['name' => 'Name', 'package_category_id' => 'Category', 'price_cents' => 'Price', 'is_featured' => 'Featured', 'needs_price_approval' => 'Price unconfirmed', 'is_active' => 'Active'],
                'search' => ['name', 'slug'], 'order' => ['package_category_id', 'sort_order'], 'with' => ['category', 'features'],
                'filters' => ['package_category_id' => fn () => PackageCategory::orderBy('sort_order')->pluck('name', 'id')->all()],
                'notice' => 'Prices were imported from the reference site audit (docs/REFERENCE-AUDIT.md). Untick "Price unconfirmed" once the owner approves each price.',
                'fields' => [
                    'package_category_id' => ['type' => 'select', 'label' => 'Category', 'rules' => 'required|exists:package_categories,id', 'options' => fn () => PackageCategory::orderBy('sort_order')->pluck('name', 'id')->all()],
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:100', 'unique' => true],
                    'tagline' => ['type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'price_cents' => ['type' => 'money', 'label' => 'Price', 'rules' => 'required|numeric|min:0|max:1000000'],
                    'compare_at_cents' => ['type' => 'money', 'label' => 'Compare-at price', 'rules' => 'nullable|numeric|min:0|max:1000000', 'help' => 'Only use a genuine previous price.'],
                    'price_is_starting' => $yes + ['label' => 'Show as “starting at”'],
                    'delivery_time' => ['type' => 'text', 'rules' => 'nullable|string|max:60'],
                    'revisions' => ['type' => 'text', 'rules' => 'nullable|string|max:60'],
                    'badge' => ['type' => 'text', 'rules' => 'nullable|string|max:30'],
                    'features' => ['type' => 'features', 'rules' => 'nullable|string|max:10000', 'help' => 'One per line. Optional group: "Website | Responsive layout". Prefix with * to highlight.'],
                    'meta' => ['type' => 'json', 'rules' => 'nullable|json', 'help' => 'download_formats (["png","svg"]), png_width, quote_required, concepts…'],
                    'is_featured' => $yes, 'needs_price_approval' => $yes + ['label' => 'Price unconfirmed', 'default' => true], 'is_active' => $yes + ['default' => true],
                    'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'package-categories' => [
                'model' => PackageCategory::class, 'label' => 'Package categories', 'singular' => 'category', 'gate' => 'manage-catalog', 'group' => 'Catalogue',
                'columns' => ['name' => 'Name', 'kind' => 'Kind', 'show_on_home' => 'On home', 'is_active' => 'Active', 'sort_order' => 'Order'], 'order' => ['sort_order'],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:80', 'unique' => true],
                    'kind' => ['type' => 'select', 'rules' => 'required|in:standard,promo,bundle', 'options' => ['standard' => 'Standard', 'promo' => 'Promotional', 'bundle' => 'Bundle']],
                    'service_id' => ['type' => 'select', 'label' => 'Service', 'rules' => 'nullable|exists:services,id', 'options' => fn () => Service::orderBy('sort_order')->pluck('name', 'id')->all()],
                    'tagline' => ['type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'description' => ['type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                    'show_on_home' => $yes, 'is_active' => $yes + ['default' => true], 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'addons' => [
                'model' => PackageAddon::class, 'label' => 'Checkout add-ons', 'singular' => 'add-on', 'gate' => 'manage-catalog', 'group' => 'Catalogue',
                'columns' => ['name' => 'Name', 'price_cents' => 'Price', 'needs_price_approval' => 'Price unconfirmed', 'is_active' => 'Active'], 'order' => ['sort_order'],
                'notice' => 'Add-ons with a price of 0 are never offered at checkout.',
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:100', 'unique' => true],
                    'description' => ['type' => 'textarea', 'rules' => 'nullable|string|max:500'],
                    'price_cents' => ['type' => 'money', 'label' => 'Price', 'rules' => 'required|numeric|min:0|max:1000000'],
                    'needs_price_approval' => $yes + ['label' => 'Price unconfirmed', 'default' => true], 'is_active' => $yes,
                    'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],

            // ----------------------------------------------------------------- Logo engine (admin only)
            'logo-styles' => [
                'model' => LogoCategory::class, 'label' => 'Logo styles', 'singular' => 'style', 'gate' => 'manage-settings', 'group' => 'Logo engine', 'no_create' => true, 'no_delete' => true,
                'columns' => ['name' => 'Name', 'slug' => 'Slug', 'is_active' => 'Active', 'sort_order' => 'Order'], 'order' => ['sort_order'],
                'notice' => 'Style slugs are used by the concept generator and cannot be changed here.',
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:60'],
                    'summary' => ['type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'description' => ['type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                    'is_active' => $yes, 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'logo-symbols' => [
                'model' => LogoSymbol::class, 'label' => 'Icons & containers', 'singular' => 'icon', 'gate' => 'manage-settings', 'group' => 'Logo engine', 'engine' => true,
                'columns' => ['svg' => 'Preview', 'name' => 'Name', 'kind' => 'Kind', 'is_active' => 'Active'], 'search' => ['name', 'slug'], 'order' => ['kind', 'name'],
                'filters' => ['kind' => fn () => ['icon' => 'Icon', 'abstract' => 'Abstract', 'container' => 'Container']],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:80', 'unique' => true],
                    'kind' => ['type' => 'select', 'rules' => 'required|in:icon,abstract,container', 'options' => ['icon' => 'Icon', 'abstract' => 'Abstract', 'container' => 'Container (monogram/badge)']],
                    'svg' => ['type' => 'svg', 'label' => 'SVG markup', 'rules' => 'required|string|max:20000', 'help' => 'Inner markup for a 0 0 100 100 viewBox. Use {c1} and {c2} for colours. Scripts, events and external references are removed.'],
                    'tags' => ['type' => 'tags', 'rules' => 'nullable|string|max:300'],
                    'industries' => ['type' => 'tags', 'rules' => 'nullable|string|max:1000', 'help' => 'Industry slugs, comma separated.'],
                    'styles' => ['type' => 'tags', 'rules' => 'nullable|string|max:300', 'help' => 'Style slugs, comma separated.'],
                    'two_tone' => $yes, 'is_active' => $yes + ['default' => true],
                ],
            ],
            'logo-fonts' => [
                'model' => LogoFont::class, 'label' => 'Logo fonts', 'singular' => 'font', 'gate' => 'manage-settings', 'group' => 'Logo engine', 'no_create' => true, 'no_delete' => true, 'engine' => true,
                'columns' => ['name' => 'Name', 'category' => 'Category', 'license' => 'Licence', 'is_active' => 'Active'], 'order' => ['sort_order'],
                'notice' => 'Fonts are self-hosted OFL files with measured metrics. Adding a font requires the file and metrics (see docs/ASSET-INVENTORY.md).',
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'personalities' => ['type' => 'tags', 'rules' => 'nullable|string|max:300'],
                    'is_active' => $yes, 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'palettes' => [
                'model' => ColorPalette::class, 'label' => 'Colour palettes', 'singular' => 'palette', 'gate' => 'manage-settings', 'group' => 'Logo engine', 'engine' => true,
                'columns' => ['colors' => 'Colours', 'name' => 'Name', 'family' => 'Family', 'is_active' => 'Active'], 'order' => ['sort_order'],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:60'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:60', 'unique' => true],
                    'family' => ['type' => 'select', 'rules' => 'required|in:blue,green,teal,red,orange,yellow,purple,pink,neutral', 'options' => array_combine($f = ['blue', 'green', 'teal', 'red', 'orange', 'yellow', 'purple', 'pink', 'neutral'], array_map('ucfirst', $f))],
                    'colors' => ['type' => 'json', 'rules' => 'required|json', 'help' => '{"primary":"#…","secondary":"#…","text":"#…","background":"#…","muted":"#…"}'],
                    'personalities' => ['type' => 'tags', 'rules' => 'nullable|string|max:300'],
                    'is_active' => $yes + ['default' => true], 'sort_order' => ['type' => 'number', 'rules' => 'nullable|integer|min:0'],
                ],
            ],
            'industries' => [
                'model' => Industry::class, 'label' => 'Industries', 'singular' => 'industry', 'gate' => 'manage-settings', 'group' => 'Logo engine',
                'columns' => ['name' => 'Name', 'slug' => 'Slug'], 'search' => ['name'], 'order' => ['name'],
                'fields' => [
                    'name' => ['type' => 'text', 'rules' => 'required|string|max:80'],
                    'slug' => ['type' => 'text', 'rules' => 'nullable|alpha_dash|max:80', 'unique' => true],
                    'keywords' => ['type' => 'tags', 'rules' => 'nullable|string|max:500'],
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }
}
