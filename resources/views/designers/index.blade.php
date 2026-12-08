@extends('layouts.app')
@section('content')
<section class="page-hero">
    <div class="container-wide page-hero--split">
        <div>
            @include('partials.breadcrumbs')
            <p class="eyebrow">Join our design team</p>
            <h1>Do your best work on real briefs.</h1>
            <p class="lead">We work with logo, brand, web and motion designers who care about craft. Apply below — our creative team reviews every application.</p>
            <a class="btn btn-primary btn-lg mt-3" href="#apply">Apply now</a>
        </div>
        <div class="join__perks" data-stagger>
            <div class="join__perk"><x-icon name="pen" /><strong>Structured briefs</strong><p>Clear goals, references and feedback from day one.</p></div>
            <div class="join__perk"><x-icon name="globe" /><strong>Remote-friendly</strong><p>Work with our team from wherever you are.</p></div>
            <div class="join__perk"><x-icon name="layers" /><strong>Variety</strong><p>Logos, identities, websites and motion across many industries.</p></div>
            <div class="join__perk"><x-icon name="users" /><strong>Review culture</strong><p>Constructive critique from experienced designers.</p></div>
        </div>
    </div>
</section>

<section class="section section--white" id="apply" style="scroll-margin-top:var(--header-h)">
    <div class="container-wide row g-5">
        <div class="col-lg-4">
            <h2>Apply</h2>
            <p class="text-muted">Share a portfolio link or upload up to five samples. Applications are reviewed by our creative team; we reply to every applicant by email.</p>
            <ol class="numbered small">
                <li><span>Submit your application</span></li>
                <li><span>Portfolio review by our creative team</span></li>
                <li><span>Short call and a paid test brief, if it's a fit</span></li>
                <li><span>Approved designers get a designer account</span></li>
            </ol>
        </div>
        <div class="col-lg-8">
            <form class="form-card" method="POST" action="{{ route('designers.apply') }}" enctype="multipart/form-data" data-once novalidate>
                @csrf
                <x-form.spam-guard />
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="da-name">Full name *</label>
                        <input class="form-control @error('full_name') is-invalid @enderror" id="da-name" name="full_name" value="{{ old('full_name') }}" required maxlength="120" autocomplete="name">
                        @error('full_name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="da-email">Email *</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="da-email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email">
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6"><x-form.country name="country" id="da-country" :value="old('country')" required /></div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="da-phone">Phone</label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="da-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="32" autocomplete="tel">
                        @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="da-exp">Experience *</label>
                        <select class="form-select @error('experience') is-invalid @enderror" id="da-exp" name="experience" required>
                            <option value="">Select…</option>
                            @foreach ($experience as $k => $l)<option value="{{ $k }}" @selected(old('experience') === $k)>{{ $l }}</option>@endforeach
                        </select>
                        @error('experience')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="da-url">Portfolio link</label>
                        <input class="form-control @error('portfolio_url') is-invalid @enderror" id="da-url" type="url" name="portfolio_url" value="{{ old('portfolio_url') }}" placeholder="https://" maxlength="255">
                        @error('portfolio_url')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <fieldset class="col-12">
                        <legend class="form-label fw-bold fs-6">Specialties *</legend>
                        <div class="chip-group">
                            @foreach ($specialties as $k => $l)<label class="chip"><input type="checkbox" name="specialties[]" value="{{ $k }}" @checked(in_array($k, old('specialties', [])))><span>{{ $l }}</span></label>@endforeach
                        </div>
                        @error('specialties')<div class="field-error">{{ $message }}</div>@enderror
                    </fieldset>
                    <div class="col-12">
                        <label class="form-label fw-bold" for="da-files">Work samples</label>
                        <input class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror" id="da-files" type="file" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp" aria-describedby="da-files-help">
                        <div class="form-text" id="da-files-help">PDF, JPG, PNG or WebP · up to 5 files · 10 MB each.</div>
                        @error('files')<div class="field-error">{{ $message }}</div>@enderror
                        @foreach ($errors->get('files.*') as $msgs)<div class="field-error">{{ $msgs[0] }}</div>@endforeach
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold" for="da-intro">Tell us about yourself *</label>
                        <textarea class="form-control @error('introduction') is-invalid @enderror" id="da-intro" name="introduction" rows="5" maxlength="3000" required>{{ old('introduction') }}</textarea>
                        @error('introduction')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" value="1" id="da-terms" @checked(old('terms'))>
                            <label class="form-check-label" for="da-terms">I confirm the samples I submit are my own work, and I agree to the <a href="{{ route('legal.privacy-policy') }}" target="_blank">privacy policy</a>. *</label>
                        </div>
                        @error('terms')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12"><button class="btn btn-primary btn-lg" type="submit">Submit application</button></div>
                </div>
            </form>
        </div>
    </div>
</section>
@if ($faqs->isNotEmpty())
<section class="section"><div class="container-narrow"><h2 class="mb-4">Designer FAQs</h2>@include('partials.faq-list', ['faqs' => $faqs, 'id' => 'designer-faq'])</div></section>
@endif
@endsection
