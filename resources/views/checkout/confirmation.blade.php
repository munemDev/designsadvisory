@extends('layouts.app')
@section('content')
<section class="section"><div class="container-narrow">
    <div class="text-center mb-5">
        <div class="success-mark mx-auto mb-4" aria-hidden="true"><x-icon name="check" /></div>
        <h1>Order received</h1>
        <p class="lead">Thank you, {{ \Illuminate\Support\Str::before($order->customer_name, ' ') }}. Your order reference is <strong>{{ $order->reference }}</strong>.</p>
        @include('checkout.partials.payment-status', ['order' => $order])
    </div>
    <div class="panel">
        <h2 class="h5">Summary</h2>
        <table class="table-clean w-100">
            <tbody>
                @foreach ($order->items as $item)<tr><td>{{ $item->name }}</td><td class="text-end">{{ \App\Support\Money::format($item->line_total_cents, $order->currency) }}</td></tr>@endforeach
                @if ($order->tax_cents)<tr><td>Tax</td><td class="text-end">{{ \App\Support\Money::format($order->tax_cents, $order->currency) }}</td></tr>@endif
                <tr class="fw-bold"><td>Total</td><td class="text-end">{{ $order->total() }}</td></tr>
            </tbody>
        </table>
        <p class="small text-muted mb-0">A confirmation email has been sent to {{ $order->customer_email }}. Keep this page's link to check your order status.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
        @if ($order->design && $order->isPaid())<a class="btn btn-ink" href="{{ route('logo-maker.packages', $order->design) }}">Download your logo files</a>@endif
        @auth<a class="btn btn-outline-ink" href="{{ route('account.orders.show', $order) }}">View in your account</a>
        @else<a class="btn btn-outline-ink" href="{{ route('register') }}">Create an account to track this order</a>@endauth
        <a class="btn btn-link" href="{{ route('home') }}">Back to home</a>
    </div>
</div></section>
@endsection
