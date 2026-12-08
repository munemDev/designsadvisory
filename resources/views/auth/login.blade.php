@extends('auth.layout')
@section('auth_title', 'Sign in')
@section('auth_lead', 'Access your saved designs, briefs and orders.')
@section('auth_body')
<form method="POST" action="{{ route('login') }}" class="d-grid gap-3" data-once novalidate>
    @csrf
    <div><label class="form-label fw-bold" for="lg-email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="lg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="lg-pass">Password</label><input class="form-control" id="lg-pass" type="password" name="password" required autocomplete="current-password"></div>
    <div class="d-flex justify-content-between align-items-center">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" value="1" id="lg-remember"><label class="form-check-label" for="lg-remember">Keep me signed in</label></div>
        <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
    </div>
    <button class="btn btn-primary btn-lg" type="submit">Sign in</button>
    <p class="small text-center mb-0">New here? <a href="{{ route('register') }}">Create an account</a></p>
</form>
@endsection
