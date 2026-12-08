@extends('account.layout')
@section('account')
<h1 class="h2 mb-4">Hello, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
<div class="row g-3 mb-5">
    <div class="col-sm-6 col-xl-3"><a class="panel d-block text-decoration-none" href="{{ route('logo-maker.start') }}"><x-icon name="wand" /><strong class="d-block mt-2">Design a logo</strong><small class="text-muted">Open the logo maker</small></a></div>
    <div class="col-sm-6 col-xl-3"><a class="panel d-block text-decoration-none" href="{{ route('brief.landing') }}"><x-icon name="pen" /><strong class="d-block mt-2">Custom design</strong><small class="text-muted">Start a brief</small></a></div>
    <div class="col-sm-6 col-xl-3"><a class="panel d-block text-decoration-none" href="{{ route('account.orders') }}"><x-icon name="cart" /><strong class="d-block mt-2">{{ $orders->count() }} recent orders</strong><small class="text-muted">Track progress</small></a></div>
    <div class="col-sm-6 col-xl-3"><a class="panel d-block text-decoration-none" href="{{ route('account.support') }}"><x-icon name="chat" /><strong class="d-block mt-2">{{ $openTickets }} open requests</strong><small class="text-muted">Get help</small></a></div>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 mb-0">Recent designs</h2><a class="small fw-bold" href="{{ route('account.designs') }}">All designs</a></div>
@include('account.partials.designs', ['designs' => $designs])
<div class="d-flex justify-content-between align-items-center mb-3 mt-5"><h2 class="h4 mb-0">Recent orders</h2><a class="small fw-bold" href="{{ route('account.orders') }}">All orders</a></div>
@include('account.partials.orders', ['orders' => $orders])
@if ($briefs->isNotEmpty())
    <h2 class="h4 mb-3 mt-5">Briefs</h2>
    @include('account.partials.briefs', ['briefs' => $briefs])
@endif
@endsection
