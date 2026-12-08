@php($seo = \App\Support\Seo::resolve())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta property="og:site_name" content="{{ $brand['name'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#101820">
    <link rel="icon" href="{{ asset($brand['favicon'] ?? 'favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/site/manrope.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/site/inter.woff2" as="font" type="font/woff2" crossorigin>
    @stack('head')
    <style>:root{--primary:{{ preg_match('/^#[0-9a-fA-F]{6}$/', $brand['color_primary'] ?? '') ? $brand['color_primary'] : '#00C896' }};--secondary:{{ preg_match('/^#[0-9a-fA-F]{6}$/', $brand['color_accent'] ?? '') ? $brand['color_accent'] : '#0B8F6E' }}}</style>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode(array_values(array_filter([
        ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $brand['name'], 'url' => url('/'), 'email' => $brand['email'] ?? null, 'telephone' => $brand['phone'] ?? null, 'sameAs' => array_values(\App\Support\Brand::socials())],
        $seo['breadcrumbs'] ? ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($seo['breadcrumbs'])->values()->map(fn ($b, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $b[0], 'item' => $b[1] ?? url()->current()])->all()] : null,
        ...$seo['schema'],
    ])), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @if(app()->isProduction() && ! empty($brand['analytics_head']))
        {!! $brand['analytics_head'] !!}
    @endif
</head>
<body class="@yield('body_class')" @if(old('form_id') === 'lm-' && $errors->any()) data-open-modal="leadModal" @endif>
    <a class="skip-link" href="#main">Skip to content</a>
    @unless(View::hasSection('bare'))
        @include('partials.header')
    @endunless
    <main id="main" tabindex="-1">
        @include('partials.flash')
        @yield('content')
    </main>
    @unless(View::hasSection('bare') || View::hasSection('no_footer'))
        @include('partials.footer')
    @endunless
    @include('partials.lead-modal')
    @unless(View::hasSection('bare') || request()->routeIs('logo-maker.*', 'checkout.*', 'payment.*', 'brief.*', 'quick-brief*', 'account.*', 'designer.*', 'login', 'register', 'password.*', 'verification.*'))
        @include('partials.business-modal')
    @endunless
    @include('partials.lightbox')
    @stack('scripts')
    @if(! empty($brand['chat_embed']) && app()->isProduction())
        {!! $brand['chat_embed'] !!}
    @endif
</body>
</html>
