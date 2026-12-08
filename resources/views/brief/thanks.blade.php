@extends('layouts.app')
@section('content')
<section class="section"><div class="container-narrow text-center">
    <div class="success-mark mx-auto mb-4" aria-hidden="true"><x-icon name="check" /></div>
    <h1>Thank you{{ $brief->contact_name ? ', '.\Illuminate\Support\Str::before($brief->contact_name, ' ') : '' }}!</h1>
    <p class="lead">Your brief{{ $brief->business_name ? ' for '.$brief->business_name : '' }} has reached our design team.
        @if ($brief->skipped_at_step) We'll contact you shortly to talk through your ideas. @else A designer will review it and be in touch if anything needs clarifying. @endif</p>
    <p class="text-muted small">A confirmation has been sent to {{ $brief->contact_email }}.</p>
    <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
        @if ($order)
            @auth<a class="btn btn-ink btn-lg" href="{{ route('account.orders.show', $order) }}">View order {{ $order->reference }}</a>@endauth
        @else
            <a class="btn btn-primary btn-lg" href="{{ route('select-package', ['category' => 'logo-packages', 'brief' => $brief->uuid]) }}">Choose a package</a>
        @endif
        <a class="btn btn-outline-ink btn-lg" href="{{ route('portfolio.index') }}">Browse our work</a>
    </div>
    @guest<p class="small mt-4"><a href="{{ route('register') }}">Create an account</a> to track your brief and orders in one place.</p>@endguest
</div></section>
@endsection
