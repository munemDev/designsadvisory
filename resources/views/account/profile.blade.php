@extends('account.layout')
@section('account')
<h1 class="h2 mb-4">Profile</h1>
<form class="panel mb-4" method="POST" action="{{ route('account.profile.update') }}" novalidate>
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label fw-bold" for="pf-name">Name</label><input class="form-control @error('name') is-invalid @enderror" id="pf-name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">@error('name')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label fw-bold" for="pf-email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="pf-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><x-form.country name="country" id="pf-country" :value="auth()->user()->country" /></div>
        <div class="col-md-6"><label class="form-label fw-bold" for="pf-phone">Phone</label><input class="form-control @error('phone') is-invalid @enderror" id="pf-phone" type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel">@error('phone')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-12"><label class="form-label fw-bold" for="pf-company">Company</label><input class="form-control" id="pf-company" name="company" value="{{ old('company', auth()->user()->company) }}" autocomplete="organization"></div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Save profile</button></div>
    </div>
</form>
<form class="panel" method="POST" action="{{ route('account.profile.password') }}" novalidate>
    @csrf @method('PUT')
    <h2 class="h5">Change password</h2>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label fw-bold" for="pw-current">Current password</label><input class="form-control @error('current_password') is-invalid @enderror" id="pw-current" type="password" name="current_password" autocomplete="current-password">@error('current_password')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label fw-bold" for="pw-new">New password</label><input class="form-control @error('password') is-invalid @enderror" id="pw-new" type="password" name="password" autocomplete="new-password">@error('password')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label fw-bold" for="pw-new2">Confirm</label><input class="form-control" id="pw-new2" type="password" name="password_confirmation" autocomplete="new-password"></div>
        <div class="col-12"><button class="btn btn-outline-ink" type="submit">Change password</button></div>
    </div>
</form>
@endsection
