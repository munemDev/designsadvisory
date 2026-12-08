@extends('layouts.app')
@section('no_footer', true)
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush

@section('content')
<div class="wizard">
    @include('logo-maker.partials.progress', ['current' => 5, 'back' => route('logo-maker.editor', $design)])
    <div class="wizard__body pt-4">
        <div class="container-wide">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="eyebrow mb-1">{{ $design->business_name }}</p>
                    <h1 class="h2 mb-0">See your logo in the real world.</h1>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-ink" href="{{ route('logo-maker.editor', $design) }}"><x-icon name="pen" /> Keep editing</a>
                    <a class="btn btn-primary" href="{{ route('logo-maker.packages', $design) }}">Choose a package <x-icon name="arrow-right" class="icon-arrow" /></a>
                </div>
            </div>
            <div class="mockup-grid">
                @foreach ($scenes as $key => $scene)
                    <figure>
                        <div>{!! $scene['svg'] !!}</div>
                        <figcaption>{{ $scene['label'] }} <span class="live-dot">Your design</span></figcaption>
                    </figure>
                @endforeach
            </div>
            <p class="small text-muted mt-4">Mockups are illustrative previews generated from your design. Printed colours may vary slightly.</p>
        </div>
    </div>
</div>
@endsection
