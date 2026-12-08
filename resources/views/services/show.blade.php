@extends('layouts.app')
@section('content')
@php($photo = ['business-stationery' => 'portfolio/work/branding/over-under-stationery.webp', 'social-media-design' => null][$service->slug] ?? null)
<section class="page-hero">
    <div class="container-wide @if($photo) page-hero--split @endif">
        <div>
        @include('partials.breadcrumbs')
        <p class="eyebrow">{{ $service->name }}</p>
        <h1>{{ $content['hero'] ?? $service->tagline }}</h1>
        <p class="lead">{{ $service->summary }}</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="quote" data-service="{{ $service->slug }}" data-title="{{ $service->name }} — request a quote">Request a quote</button>
            @if ($categories->isNotEmpty())<a class="btn btn-outline-ink btn-lg" href="#packages">See packages</a>@endif
        </div>
        </div>
        @if ($photo)<figure class="service-hero-media reveal"><img src="{{ asset('assets/images/'.$photo) }}" alt="" width="1200" height="900" fetchpriority="high"></figure>@endif
    </div>
</section>
@if (! empty($content['types']))
<section class="section section--white">
    <div class="container-wide">
        <div class="section-head"><p class="eyebrow">What we offer</p><h2>{{ $service->name }} services</h2></div>
        <div class="feature-cards" data-stagger>
            @foreach ($content['types'] as $t)<div class="feature-card"><x-icon :name="$service->icon ?: 'sparkle'" /><h3>{{ $t }}</h3></div>@endforeach
        </div>
    </div>
</section>
@endif
@if (! empty($content['process']))
<section class="section section--dark">
    <div class="container-wide">
        <div class="section-head"><p class="eyebrow">Process</p><h2 class="text-white">How we work</h2></div>
        <div class="process">@foreach ($content['process'] as $p)<div class="process__step"><h3>{{ $p }}</h3></div>@endforeach</div>
    </div>
</section>
@endif
@if ($categories->isNotEmpty())
<section class="section section--tint" id="packages"><div class="container-wide">
    <div class="section-head section-head--center"><h2>Packages</h2></div>
    @include('partials.price-section', ['categories' => $categories])
</div></section>
@endif
<section class="section"><div class="container-wide contact-grid">
    <div><p class="eyebrow">Get a quote</p><h2>Tell us about your project.</h2><p class="lead">We will reply with a recommendation and a clear price.</p></div>
    <div class="form-card"><x-lead-form type="quote" :service="$service->slug" prefix="svc-" /></div>
</div></section>
@endsection
