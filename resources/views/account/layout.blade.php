@extends('layouts.app')
@section('content')
<section class="section pt-4 account">
    <div class="container-wide row g-4">
        <nav class="col-lg-3" aria-label="Account">
            <div class="account-nav">
                <p class="small text-muted mb-2">Signed in as<br><strong class="text-body">{{ auth()->user()->name }}</strong></p>
                @foreach ([['account.dashboard', 'Overview', 'grid'], ['account.designs', 'Saved designs', 'pen'], ['account.briefs', 'Briefs', 'book'], ['account.orders', 'Orders', 'cart'], ['account.support', 'Support', 'chat'], ['account.profile', 'Profile', 'user']] as [$r, $l, $i])
                    <a href="{{ route($r) }}" @if(request()->routeIs($r.'*')) aria-current="page" @endif><x-icon :name="$i" /> {{ $l }}</a>
                @endforeach
                @if (auth()->user()->isStaff())<a href="{{ route('admin.dashboard') }}"><x-icon name="lock" /> Admin</a>@endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link p-0 mt-2" type="submit">Sign out</button></form>
            </div>
        </nav>
        <div class="col-lg-9">
            @if (! auth()->user()->hasVerifiedEmail())
                <div class="notice mb-4" role="note">Please confirm your email address to link past orders to your account. <form class="d-inline" method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-link p-0 align-baseline">Resend link</button></form></div>
            @endif
            @yield('account')
        </div>
    </div>
</section>
@endsection
