<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| 301 redirects for the reference site's legacy URLs (docs/PAGE-INVENTORY.md).
*/
$map = [
    'index.php' => 'home',
    'about_us.php' => 'about',
    'mission-vision.php' => 'about',
    'how_its_work.php' => 'how-it-works',
    'pricing.php' => 'pricing',
    'portfolio.php' => 'portfolio.index',
    'website-design.php' => 'services.website',
    'logo-animation.php' => 'services.logo-animation',
    'faqs.php' => 'faqs',
    'contact_us.php' => 'contact',
    'designer.php' => 'designers.index',
    'selectPackages.php' => 'select-package',
    'privacy-policy.php' => 'legal.privacy-policy',
    'terms-condition.php' => 'legal.terms-and-conditions',
    'cancellation-policy.php' => 'legal.cancellation-policy',
    'refund-policy.php' => 'legal.refund-policy',
    'logo-types.php' => 'logo-types',
];
foreach ($map as $old => $route) {
    Route::get('/'.$old, fn () => redirect()->route($route, [], 301));
}

$services = ['animated-videos.php' => 'video-animation', 'book-publications.php' => 'book-publishing', 'mobile-application.php' => 'mobile-apps', 'amazon-marketing.php' => 'amazon-marketing'];
foreach ($services as $old => $slug) {
    Route::get('/'.$old, fn () => redirect()->route('services.show', $slug, 301));
}

// Reference logo-engine entry point: /step1.php?cname=Acme → /logo-maker?name=Acme
Route::get('/step1.php', fn (Request $r) => redirect()->route('logo-maker.start', array_filter(['name' => $r->query('cname')]), 301));
