@extends('layouts.app')
@section('content')
<section class="page-hero pb-3">
    <div class="container-narrow">
        @include('partials.breadcrumbs')
        <h1>{{ $page->title }}</h1>
        <p class="text-muted small">Last updated {{ $page->updated_at?->format('j F Y') }}</p>
        @if ($page->needs_legal_review && ! app()->isProduction())
            <div class="notice notice--warn" role="note"><strong>Draft template.</strong> This page has not been reviewed by a legal professional yet (visible outside production only).</div>
        @endif
    </div>
</section>
<section class="section pt-0">
    <div class="container-narrow prose">{!! $body !!}</div>
</section>
@endsection
