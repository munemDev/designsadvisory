@extends('auth.layout')
@section('auth_title', 'Confirm your email')
@section('auth_lead', 'We sent a confirmation link to '.auth()->user()->email.'. Click it to finish setting up your account.')
@section('auth_body')
<form method="POST" action="{{ route('verification.send') }}" class="d-grid gap-2">
    @csrf
    <button class="btn btn-outline-ink" type="submit">Resend the link</button>
    <a class="btn btn-link" href="{{ route('account.dashboard') }}">Continue to your account</a>
</form>
@endsection
