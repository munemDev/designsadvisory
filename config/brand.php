<?php

// Brand defaults. Every value can be overridden in Admin → Settings (stored in the `settings` table).
return [
    'name' => env('BRAND_NAME', 'Designs Advisory'),
    'tagline' => env('BRAND_TAGLINE', 'Logo design studio & online logo maker'),
    'domain' => env('BRAND_DOMAIN', 'designsadvisory.test'),
    'email' => env('BRAND_EMAIL', 'hello@designsadvisory.test'),
    'orders_email' => env('BRAND_ORDERS_EMAIL', env('BRAND_EMAIL', 'hello@designsadvisory.test')),
    'phone' => env('BRAND_PHONE'),
    'whatsapp' => env('BRAND_WHATSAPP'),
    'address' => env('BRAND_ADDRESS'),
    'hours' => env('BRAND_HOURS', 'Mon – Fri, 9 AM – 6 PM'),
    'currency' => env('BRAND_CURRENCY', 'USD'),
    'logo' => env('BRAND_LOGO'), // path under public/, null = typographic logo
    'favicon' => env('BRAND_FAVICON', 'favicon.svg'),
    'color_primary' => env('BRAND_COLOR_PRIMARY', '#00C896'),
    'color_accent' => env('BRAND_COLOR_ACCENT', '#0B8F6E'),
    'copyright' => env('BRAND_COPYRIGHT'),
    'seo_description' => env('BRAND_SEO_DESCRIPTION', 'Design your logo online in minutes or work with a professional designer. Logo, branding, website and logo animation packages.'),
    'og_image' => 'assets/images/og-default.png',
    // Search indexing is off unless explicitly enabled (keeps staging out of search engines).
    'indexing' => (bool) env('SEO_INDEXING', false),
    'tax_rate_bps' => (int) env('TAX_RATE_BPS', 0), // basis points, e.g. 825 = 8.25%
];
