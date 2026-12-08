@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
<section class="page-hero">
    <div class="container-wide page-hero--split">
        <div>
            @include('partials.breadcrumbs')
            <p class="eyebrow">About {{ $brand['name'] }}</p>
            <h1>Design help for businesses at every stage.</h1>
            <p class="lead">Some businesses need a logo today. Others need a designer to think it through with them. We built a studio that offers both — a self-serve logo maker and a team of professional designers.</p>
        </div>
        <div class="media-frame reveal" aria-hidden="true">{!! $showcase->scene('letterhead', 'hero-c') !!}</div>
    </div>
</section>

<section class="section section--white">
    <div class="container-wide">
        <div class="section-head"><p class="eyebrow">What we believe</p><h2>Good design should be easy to start and hard to outgrow.</h2></div>
        <div class="feature-cards" data-stagger>
            <div class="feature-card"><x-icon name="wand" /><h3>Start in minutes</h3><p>Our logo maker turns your business name into editable concepts using real typefaces, icons and palettes — no stock thumbnails, no account required.</p></div>
            <div class="feature-card"><x-icon name="pen" /><h3>Refined by people</h3><p>When you need something original, a designer works from a written brief and keeps going until it is right for your package.</p></div>
            <div class="feature-card"><x-icon name="layers" /><h3>Built to extend</h3><p>Stationery, social, websites and animation all grow from the same identity so your brand looks consistent everywhere.</p></div>
            <div class="feature-card"><x-icon name="shield" /><h3>Honest by default</h3><p>Prices are shown up front and confirmed at checkout. Files are released only when payment is confirmed. We never sell your details.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-wide row g-5 align-items-center">
        <div class="col-lg-6">
            <p class="eyebrow">Our services</p>
            <h2 class="mb-4">One team for your whole identity.</h2>
            <ul class="check-list mb-4">
                @foreach (\App\Support\Nav::services() as $s)<li><x-icon name="check" /> <a href="{{ $s->url() }}">{{ $s->name }}</a> — {{ $s->tagline }}</li>@endforeach
            </ul>
        </div>
        <div class="col-lg-6"><div class="media-frame" aria-hidden="true">{!! $showcase->scene('signage', 'hero-f', 1) !!}</div></div>
    </div>
</section>

<section class="section">
    <div class="container-wide"><div class="cta-band">
        <div>
            <h2 class="mb-3">Ready when you are.</h2>
            <p class="lead mb-4">Start with the logo maker, or tell a designer about your business.</p>
            <div class="d-flex flex-wrap gap-2"><a class="btn btn-primary btn-lg" href="{{ route('logo-maker.start') }}">Start designing</a><a class="btn btn-outline-light btn-lg" href="{{ route('brief.landing') }}">Get a custom logo</a></div>
        </div>
        <div class="cta-band__art" aria-hidden="true"><div>{!! $showcase->logo('hero-a') !!}</div><div>{!! $showcase->logo('hero-e') !!}</div><div>{!! $showcase->logo('hero-d', 2) !!}</div></div>
    </div></div>
</section>
@endsection
