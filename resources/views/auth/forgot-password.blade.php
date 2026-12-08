@extends('auth.layout')
@section('auth_title', 'Reset your password')
@section('auth_lead', "Enter your email and we'll send you a reset link.")
@section('auth_body')
<form method="POST" action="{{ route('password.email') }}" class="d-grid gap-3" data-once novalidate>
    @csrf
    <div><label class="form-label fw-bold" for="fp-email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="fp-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
    <button class="btn btn-primary btn-lg" type="submit">Send reset link</button>
    <a class="small text-center" href="{{ route('login') }}">Back to sign in</a>
</form>
@endsection
