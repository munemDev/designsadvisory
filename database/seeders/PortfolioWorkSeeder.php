<?php

namespace Database\Seeders;

use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

/**
 * Real portfolio work supplied by the team (logos, branding mockups, websites).
 * Images live in public/assets/images/portfolio/work and are listed in
 * database/data/portfolio-work.json. Safe to run repeatedly: items are matched by slug.
 *
 *   php artisan db:seed --class=PortfolioWorkSeeder
 */
class PortfolioWorkSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('data/portfolio-work.json')), true);
        $categories = PortfolioCategory::pluck('id', 'slug');
        $summaries = [
            'logo-design' => 'Logo design by the Designs Advisory team.',
            'branding' => 'Brand identity applied across print and packaging.',
            'website-design' => 'Website design and build by the Designs Advisory team.',
        ];

        foreach ($items as $item) {
            PortfolioItem::updateOrCreate(['slug' => $item['slug']], [
                'portfolio_category_id' => $categories[$item['cat']],
                'title' => $item['title'],
                'summary' => $summaries[$item['cat']] ?? null,
                'media_type' => 'image',
                'image_path' => $item['image'],
                'alt' => $item['title'],
                'gallery' => isset($item['full']) ? [$item['full']] : null,
                'is_featured' => true,
                'is_placeholder' => false,
                'is_published' => true,
                'sort_order' => $item['sort'],
            ]);
        }

        // Real work now leads the homepage; engine samples stay on /portfolio only.
        PortfolioItem::where('is_placeholder', true)->update(['is_featured' => false]);
    }
}
