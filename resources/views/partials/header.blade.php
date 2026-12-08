@php
    $navServices = \App\Support\Nav::services();
    $is = fn (...$names) => request()->routeIs(...$names) ? 'active' : '';
    $links = [
        ['logo-maker.start', 'Logo Maker', 'logo-maker.*'],
        ['portfolio.index', 'Portfolio', 'portfolio.*'],
        ['pricing', 'Pricing', 'pricing'],
        ['about', 'About', 'about'],
        ['contact', 'Contact', 'contact'],
    ];
@endphp
<header class="site-header @if(request()->routeIs('home')) site-header--over @endif">
    <nav class="navbar navbar-expand-xl container-site" aria-label="Main">
        @include('partials.brand-mark')
        <div class="collapse navbar-collapse site-nav" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ $is('services.*', 'brief.*') }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                    <div class="dropdown-menu mega">
                        <div class="mega__grid">
                            @foreach ($navServices as $s)
                                <a class="mega__item" href="{{ $s->url() }}">
                                    <span class="mega__icon"><x-icon :name="$s->icon ?? 'sparkle'" /></span>
                                    <span><strong>{{ $s->name }}</strong><small>{{ $s->tagline }}</small></span>
                                </a>
                            @endforeach
                        </div>
                        <div class="mega__foot">
                            <span>Not sure where to start?</span>
                            <a href="{{ route('brief.landing') }}">Get a custom design <x-icon name="arrow-right" /></a>
                        </div>
                    </div>
                </li>
                @foreach ($links as [$route, $label, $match])
                    <li class="nav-item"><a class="nav-link {{ $is($match) }}" href="{{ route($route) }}" @if($is($match)) aria-current="page" @endif>{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="header-actions">
            @if (! empty($brand['phone']))
                <a class="header-phone d-none d-xl-inline-flex" href="{{ \App\Support\Brand::phoneHref() }}">
                    <span class="header-phone__icon"><x-icon name="phone" /></span>
                    <span class="header-phone__text"><small>Call us</small>{{ $brand['phone'] }}</span>
                </a>
            @endif
            @auth
                <a class="header-login d-none d-xl-inline-flex" href="{{ route('account.dashboard') }}">My account</a>
            @else
                <a class="header-login d-none d-xl-inline-flex" href="{{ route('login') }}">Log in</a>
            @endauth
            <a class="header-cta d-none d-sm-inline-flex" href="{{ route('logo-maker.start') }}">Start designing <x-icon name="arrow-right" /></a>
            <button class="nav-toggle d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Open menu"><x-icon name="menu" /></button>
        </div>
    </nav>
</header>

<div class="offcanvas offcanvas-end offcanvas-nav" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header">
        @include('partials.brand-mark')
        <span class="visually-hidden" id="mobileNavLabel">Menu</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-4">
        <nav aria-label="Mobile">
            @foreach ($links as [$route, $label])
                <a class="nav-link" href="{{ route($route) }}">{{ $label }}</a>
            @endforeach
            <a class="nav-link" href="{{ route('brief.landing') }}">Custom Logo Design</a>
        </nav>
        <div class="sub-links">
            <p class="eyebrow mb-2">Services</p>
            @foreach ($navServices as $s)
                <a href="{{ $s->url() }}">{{ $s->name }}</a>
            @endforeach
        </div>
        @if (! empty($brand['phone']))<a class="header-phone header-phone--menu" href="{{ \App\Support\Brand::phoneHref() }}"><span class="header-phone__icon"><x-icon name="phone" /></span><span class="header-phone__text"><small>Call us</small>{{ $brand['phone'] }}</span></a>@endif
        <div class="mt-auto d-grid gap-2">
            <a class="btn btn-primary btn-lg" href="{{ route('logo-maker.start') }}">Start Designing</a>
            @auth
                <a class="btn btn-outline-ink btn-lg" href="{{ route('account.dashboard') }}">My account</a>
            @else
                <a class="btn btn-outline-ink btn-lg" href="{{ route('login') }}">Log in</a>
            @endauth
        </div>
    </div>
</div>
