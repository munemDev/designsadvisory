@extends('layouts.app')
@section('content')
<section class="page-hero pb-3">
    <div class="container-wide text-lg-center">
        @include('partials.breadcrumbs')
        <p class="eyebrow">Digital services</p>
        <h1 class="mx-lg-auto price-hero__title">Package Pricing <span>Logo, Branding &amp; Website</span></h1>
        <p class="lead mx-lg-auto">Tier names, bundle prices and feature lists match our published rate card. Pick a package and request a quote.</p>
    </div>
</section>
<section class="section pt-0 price-section">
    <div class="container-wide">
        @if ($categories->isEmpty())
            <div class="empty-state">Packages will be listed here soon.</div>
        @else
            @include('partials.price-section', ['categories' => $categories, 'hash' => true])
        @endif
    </div>
</section>
@if ($addons->isNotEmpty())
<section class="section section--white" aria-labelledby="addons-h"><div class="container-wide">
    <div class="section-head"><p class="eyebrow">Add-ons</p><h2 id="addons-h">Add more at checkout</h2></div>
    <div class="feature-cards">
        @foreach ($addons as $a)<div class="feature-card"><h3>{{ $a->name }}</h3><p>{{ $a->description }}</p><strong>{{ \App\Support\Money::format($a->price_cents) }}</strong></div>@endforeach
    </div>
</div></section>
@endif
<section class="section"><div class="container-wide row g-5">
    <div class="col-lg-4"><p class="eyebrow">Questions</p><h2>Before you order</h2><p class="text-muted">Not sure which package fits? <button type="button" class="btn btn-link p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="discuss" data-title="Help me choose a package">Ask us</button>.</p></div>
    <div class="col-lg-8">@if($faqs->isNotEmpty())@include('partials.faq-list', ['faqs' => $faqs, 'id' => 'pricing-faq'])@endif</div>
</div></section>
@endsection
