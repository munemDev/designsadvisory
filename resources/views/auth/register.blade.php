@extends('auth.layout')
@section('auth_title', 'Create your account')
@section('auth_lead', 'Keep your logo designs, briefs and orders in one place.')
@section('auth_body')
<form method="POST" action="{{ route('register') }}" class="d-grid gap-3" data-once novalidate>
    @csrf
    <div><label class="form-label fw-bold" for="rg-name">Name</label><input class="form-control @error('name') is-invalid @enderror" id="rg-name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">@error('name')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="rg-email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="rg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="rg-pass">Password</label><input class="form-control @error('password') is-invalid @enderror" id="rg-pass" type="password" name="password" required autocomplete="new-password" aria-describedby="rg-pass-help"><div class="form-text" id="rg-pass-help">At least 8 characters.</div>@error('password')<div class="field-error">{{ $message }}</div>@enderror</div>
    <div><label class="form-label fw-bold" for="rg-pass2">Confirm password</label><input class="form-control" id="rg-pass2" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    <div class="form-check"><input class="form-check-input" type="checkbox" name="email_consent" value="1" id="rg-consent" @checked(old('email_consent'))><label class="form-check-label small" for="rg-consent">{{ \App\Support\Consent::email() }} (optional)</label></div>
    <div class="form-check"><input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" value="1" id="rg-terms"><label class="form-check-label small" for="rg-terms">I agree to the <a href="{{ route('legal.terms-and-conditions') }}" target="_blank">terms</a> and <a href="{{ route('legal.privacy-policy') }}" target="_blank">privacy policy</a>.</label>@error('terms')<div class="field-error">{{ $message }}</div>@enderror</div>
    <button class="btn btn-primary btn-lg" type="submit">Create account</button>
    <p class="small text-center mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</form>
@endsection
