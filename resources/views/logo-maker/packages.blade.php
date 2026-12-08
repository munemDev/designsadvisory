@extends('layouts.app')
@section('no_footer', true)
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush

@section('content')
<div class="wizard">
    @include('logo-maker.partials.progress', ['current' => 6, 'back' => route('logo-maker.mockups', $design)])
    <div class="wizard__body pt-4">
        <div class="container-wide">
            <div class="row g-4 align-items-center mb-5">
                <div class="col-md-5 col-lg-4">
                    <div class="concept"><div class="concept__art" style="background:{{ $design->config['bg'] }}">{!! $svg !!}</div></div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <p class="eyebrow mb-1">Almost there</p>
                    <h1 class="h2">Choose how you want your logo.</h1>
                    <p class="lead mb-0">Every package includes this design. Higher tiers add vector files, more concepts from our designers and extra brand assets.</p>
                </div>
            </div>

            @if ($unlocked)
                <div class="form-card mb-5" role="region" aria-label="Your downloads">
                    <h2 class="h5">Your files are ready</h2>
                    <p class="text-muted">Order {{ $paidOrder?->reference }} is paid. Download the formats your package includes:</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($unlocked as $fmt)
                            <a class="btn btn-dark" href="{{ route('logo-maker.designs.download', [$design, $fmt]) }}"><x-icon name="download" /> Download {{ strtoupper($fmt) }}</a>
                        @endforeach
                    </div>
                </div>
            @elseif ($pendingOrder)
                <div class="alert alert-warning mb-5" role="status">
                    You already have an order for this design (<strong>{{ $pendingOrder->reference }}</strong>) awaiting payment. Files unlock as soon as payment is confirmed.
                    @auth<a href="{{ route('account.orders.show', $pendingOrder) }}">View order</a>@endauth
                </div>
            @endif

            @if ($packages->isEmpty())
                <div class="empty-state">Logo packages are not available right now. Please <a href="{{ route('contact') }}">contact us</a>.</div>
            @else
                <div class="price-grid">
                    @foreach ($packages as $p)
                        <x-package-card :package="$p" :query="['design' => $design->uuid]" />
                    @endforeach
                </div>
            @endif
            <p class="small text-muted mt-4">Prices are confirmed on our server at checkout. Files are released only after payment is confirmed.</p>
        </div>
    </div>
</div>
@endsection
