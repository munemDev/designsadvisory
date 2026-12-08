@props(['type' => 'contact', 'service' => null, 'package' => null, 'prefix' => 'lf-', 'submit' => 'Send message', 'compact' => false])
@php($services = \App\Support\Nav::services())
@php($errors = old('form_id') && old('form_id') !== $prefix ? new \Illuminate\Support\ViewErrorBag : $errors)
<form method="POST" action="{{ route('leads.store') }}" data-once novalidate {{ $attributes->merge(['class' => 'lead-form']) }}>
    @csrf
    <x-form.spam-guard />
    <input type="hidden" name="form_id" value="{{ $prefix }}">
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="package" value="{{ $package }}">
    <input type="hidden" name="source_page" value="{{ url()->current() }}">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="{{ $prefix }}name">Your name <span aria-hidden="true">*</span></label>
            <input id="{{ $prefix }}name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $prefix }}email">Email <span aria-hidden="true">*</span></label>
            <input id="{{ $prefix }}email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required maxlength="190" autocomplete="email">
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <x-form.country :id="$prefix.'country'" />
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $prefix }}phone">Phone</label>
            <input id="{{ $prefix }}phone" type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" maxlength="32" autocomplete="tel" placeholder="Include area code">
            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $prefix }}service">Service</label>
            <select id="{{ $prefix }}service" name="service" class="form-select @error('service') is-invalid @enderror">
                <option value="">Not sure yet</option>
                @foreach ($services as $s)
                    <option value="{{ $s->slug }}" @selected(old('service', $service) === $s->slug)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <fieldset>
                <legend class="form-label">Preferred contact</legend>
                <div class="chip-group">
                    @foreach (['email' => 'Email', 'phone' => 'Call', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'] as $v => $l)
                        <label class="chip"><input type="radio" name="preferred_contact" value="{{ $v }}" @checked(old('preferred_contact', 'email') === $v)><span>{{ $l }}</span></label>
                    @endforeach
                </div>
                @error('preferred_contact')<span class="field-error">{{ $message }}</span>@enderror
            </fieldset>
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $prefix }}message">Project details <span aria-hidden="true">*</span></label>
            <textarea id="{{ $prefix }}message" name="message" rows="{{ $compact ? 3 : 4 }}" class="form-control @error('message') is-invalid @enderror" required maxlength="3000" placeholder="Tell us about your business and what you need.">{{ old('message') }}</textarea>
            @error('message')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="col-12"><x-form.consents :prefix="$prefix" /></div>
        <div class="col-12 d-flex flex-wrap gap-3 align-items-center">
            <button class="btn btn-primary btn-lg" type="submit" data-loading="Sending…">{{ $submit }} <x-icon name="arrow-right" class="icon-arrow" /></button>
            <small class="text-muted-2">We reply within one working day.</small>
        </div>
    </div>
</form>
