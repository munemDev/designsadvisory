@extends('layouts.app')
@section('content')
<section class="page-hero pb-3">
    <div class="container-wide">
        @include('partials.breadcrumbs')
        <p class="eyebrow">Select your package</p>
        <h1>What are we creating together?</h1>
        <p class="lead">Choose a service, compare the packages and continue to a secure checkout.</p>
    </div>
</section>
<section class="section pt-0" data-select-package>
    <div class="container-wide">
        @if ($categories->isEmpty())
            <div class="empty-state">No packages are available right now. Please <a href="{{ route('contact') }}">contact us</a>.</div>
        @else
            <nav class="filter-bar mb-5" aria-label="Services">
                @foreach ($categories as $c)
                    <a href="{{ route('select-package', array_filter(['category' => $c->slug, 'brief' => $brief])) }}#packages" @if($selected->is($c)) aria-current="true" class="is-active" @endif>{{ $c->name }}</a>
                @endforeach
            </nav>
            <div id="packages" style="scroll-margin-top:calc(var(--header-h) + 1rem)">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div><h2 class="mb-1">{{ $selected->name }}</h2>@if($selected->tagline)<p class="text-muted mb-0">{{ $selected->tagline }}</p>@endif</div>
                    <a class="small fw-bold" href="{{ route('pricing') }}#{{ $selected->slug }}">Compare on the pricing page</a>
                </div>
                <div class="price-grid">
                    @foreach ($selected->activePackages as $p)
                        <x-package-card :package="$p" :query="array_filter(['brief' => $brief])" />
                    @endforeach
                </div>
            </div>
        @endif
        <div class="form-card mt-5 d-md-flex justify-content-between align-items-center gap-4">
            <div><h2 class="h5 mb-1">Need something different?</h2><p class="text-muted mb-md-0">Tell us about your project and we will recommend the right package or send a custom quote.</p></div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="quote" data-title="Request a custom quote">Request a quote</button>
        </div>
    </div>
</section>
@endsection
