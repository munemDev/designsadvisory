@extends('layouts.app')
@section('no_footer', true)
@section('content')
<div class="wizard">
    @include('brief.partials.progress', ['steps' => \App\Models\BriefStep::active()->get(), 'current' => $brief->current_step])
    <div class="wizard__body"><div class="container-narrow step-enter">
        <p class="eyebrow">Skip the brief</p>
        <h1 class="wizard__title">No problem — we'll call you instead.</h1>
        <p class="lead mb-4">Leave your details and a member of our design team will get in touch to talk through your ideas. Anything you have already answered is kept.</p>
        <form class="form-card" method="POST" action="{{ route('brief.skip.store', $brief) }}" data-once novalidate>
            @csrf
            <x-form.spam-guard />
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-bold" for="sk-name">Full name *</label><input class="form-control @error('full_name') is-invalid @enderror" id="sk-name" name="full_name" value="{{ old('full_name', $answers['full_name'] ?? '') }}" required maxlength="120" autocomplete="name">@error('full_name')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label fw-bold" for="sk-email">Email *</label><input class="form-control @error('email') is-invalid @enderror" id="sk-email" type="email" name="email" value="{{ old('email', $answers['email'] ?? '') }}" required maxlength="190" autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><x-form.country name="country" id="sk-country" :value="$answers['country'] ?? null" required /></div>
                <div class="col-md-6"><label class="form-label fw-bold" for="sk-phone">Phone</label><input class="form-control @error('phone') is-invalid @enderror" id="sk-phone" type="tel" name="phone" value="{{ old('phone', $answers['phone'] ?? '') }}" maxlength="32" autocomplete="tel">@error('phone')<div class="field-error">{{ $message }}</div>@enderror</div>
                <fieldset class="col-12"><legend class="form-label fw-bold fs-6">Best way to reach you *</legend>
                    <div class="chip-group">@foreach (['email' => 'Email', 'phone' => 'Phone call', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'] as $k => $l)<label class="chip"><input type="radio" name="preferred_channel" value="{{ $k }}" @checked(old('preferred_channel', $answers['preferred_channel'] ?? 'email') === $k)><span>{{ $l }}</span></label>@endforeach</div>
                    @error('preferred_channel')<div class="field-error">{{ $message }}</div>@enderror
                </fieldset>
                <div class="col-12"><label class="form-label fw-bold" for="sk-biz">Business name</label><input class="form-control" id="sk-biz" name="business_name" maxlength="60" value="{{ old('business_name', $brief->business_name) }}"></div>
                <div class="col-12"><label class="form-label fw-bold" for="sk-notes">Anything we should know?</label><textarea class="form-control" id="sk-notes" name="notes" rows="3" maxlength="2000">{{ old('notes') }}</textarea></div>
                <div class="col-12"><x-form.consents prefix="sk-" /></div>
                <div class="col-12 d-flex flex-wrap gap-2 justify-content-between">
                    <a class="btn btn-outline-ink" href="{{ route('brief.step', [$brief, $brief->current_step]) }}">Back to the brief</a>
                    <button class="btn btn-primary btn-lg" type="submit">Send my details</button>
                </div>
            </div>
        </form>
    </div></div>
</div>
@endsection
