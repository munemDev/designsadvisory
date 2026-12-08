@extends('layouts.app')
@section('no_footer', true)
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush

@section('content')
<div class="wizard" data-module="maker-concepts" data-feed="{{ route('logo-maker.feed') }}" data-fav-url="{{ route('logo-maker.favorites.toggle') }}">
    @include('logo-maker.partials.progress', ['current' => 3, 'back' => route('logo-maker.preferences')])
    <div class="wizard__body pt-4">
        <div class="container-wide">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="eyebrow mb-1">Concepts for “{{ $business['name'] }}”</p>
                    <h1 class="h2 mb-0">Pick a favourite to customise.</h1>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-outline-ink btn-sm" href="{{ route('logo-maker.start') }}">Change name</a>
                    <button class="btn btn-outline-ink btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#favourites" aria-controls="favourites">
                        <x-icon name="heart" /> Favourites <span class="badge text-bg-dark ms-1" data-fav-count>{{ $favorites->count() }}</span>
                    </button>
                </div>
            </div>

            <form class="concept-toolbar" method="GET" action="{{ route('logo-maker.concepts') }}" data-filter-form>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <label class="visually-hidden" for="f-layout">Layout</label>
                    <select class="form-select form-select-sm w-auto" id="f-layout" name="layout">
                        <option value="">All layouts</option>
                        @foreach ($layouts as $k => $l)<option value="{{ $k }}" @selected(($filters['layout'] ?? '') === $k)>{{ $l }}</option>@endforeach
                    </select>
                    <label class="visually-hidden" for="f-color">Colour</label>
                    <select class="form-select form-select-sm w-auto" id="f-color" name="color">
                        <option value="">All colours</option>
                        @foreach ($colors as $k => $hex)<option value="{{ $k }}" @selected(($filters['color'] ?? '') === $k)>{{ ucfirst($k) }}</option>@endforeach
                    </select>
                    <button class="btn btn-sm btn-dark" type="submit" data-filter-submit>Apply</button>
                    @if ($filters)<a class="btn btn-sm btn-link" href="{{ route('logo-maker.concepts') }}">Clear</a>@endif
                </div>
                <a class="small fw-bold" href="{{ route('logo-maker.preferences') }}">Refine preferences</a>
            </form>

            <div class="concept-grid" data-concepts aria-live="polite">
                @foreach ($concepts as $c)
                    @include('logo-maker.partials.concept', ['c' => $c])
                @endforeach
            </div>

            <div class="text-center mt-5">
                <button type="button" class="btn btn-outline-ink btn-lg" data-load-more data-next="1" @if($maxPages < 2) hidden @endif>Load more concepts</button>
                <p class="small text-muted mt-3 mb-0" data-load-status role="status"></p>
            </div>

            <div class="form-card mt-5 d-md-flex align-items-center justify-content-between gap-4">
                <div>
                    <h2 class="h5 mb-1">Not quite there?</h2>
                    <p class="text-muted mb-md-0">A professional designer can create something completely original from a short brief.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('brief.landing') }}">Request a custom design</a>
            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="favourites" aria-labelledby="favourites-title">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="favourites-title">Your favourites</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p class="small text-muted" data-fav-empty @if($favorites->isNotEmpty()) hidden @endif>Tap the heart on any concept to keep it here.</p>
        <div class="d-grid gap-3" data-fav-list>
            @foreach ($favorites as $f)
                <div class="concept" data-key="{{ $f->concept_key }}">
                    <div class="concept__art" style="background:{{ $f->config['bg'] ?? '#fff' }}">{!! app(\App\Services\LogoMaker\LogoRenderer::class)->render($f->config) !!}</div>
                    <div class="concept__bar">
                        <form method="POST" action="{{ route('logo-maker.designs.store') }}" class="flex-grow-1">@csrf<input type="hidden" name="config" value="{{ json_encode($f->config) }}"><button class="btn btn-dark btn-sm w-100">Customise</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        @guest<p class="small text-muted mt-4">Favourites are kept on this device for 90 days. <a href="{{ route('register') }}">Create an account</a> to keep your saved designs safe.</p>@endguest
    </div>
</div>
@endsection
