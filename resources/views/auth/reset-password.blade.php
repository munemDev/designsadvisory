@extends('auth.layout')
@section('auth_title', 'Choose a new password')
@section('auth_body')
<form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3" data-once novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div><label class="form-label fw-bold" for="rp-email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="rp-email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="rp-pass">New password</label><input class="form-control @error('password') is-invalid @enderror" id="rp-pass" type="password" name="password" required autocomplete="new-password">@error('password')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="rp-pass2">Confirm password</label><input class="form-control" id="rp-pass2" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    <button class="btn btn-primary btn-lg" type="submit">Save password</button>
</form>
@endsection
