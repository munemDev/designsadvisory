@extends('layouts.app')
@section('content')
<section class="section"><div class="container-narrow text-center">
    @if ($order->isPaid())
        <div class="success-mark mx-auto mb-4" aria-hidden="true"><x-icon name="check" /></div>
        <h1>Payment confirmed</h1>
        <p class="lead">Thank you — order {{ $order->reference }} is paid.</p>
    @elseif ($returned === 'success')
        <h1>Confirming your payment…</h1>
        <p class="lead">We're waiting for confirmation from the payment provider for order {{ $order->reference }}. This usually takes a few seconds.</p>
        <p><a class="btn btn-outline-ink" href="{{ url()->current() }}">Refresh status</a></p>
    @else
        <h1>Payment not completed</h1>
        <p class="lead">Your order {{ $order->reference }} is saved, but payment did not go through. You have not been charged.</p>
        <p class="small text-muted">Need help? <a href="{{ route('contact') }}">Contact us</a> and quote your order reference.</p>
    @endif
    @include('checkout.partials.payment-status', ['order' => $order])
    <a class="btn btn-ink mt-3" href="{{ $confirmationUrl }}">View order details</a>
</div></section>
@endsection
