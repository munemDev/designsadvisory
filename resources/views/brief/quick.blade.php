@extends('layouts.app')
@section('bare', true)
@section('body_class', 'qb-body')
@section('content')
@php
    $old = fn ($k, $d = '') => old($k, $d);
    $errorStep = collect(['company' => 1, 'slogan' => 2, 'industry' => 3, 'keywords' => 4, 'email' => 5, 'country' => 6, 'phone' => 6])
        ->filter(fn ($n, $k) => $errors->has($k))->min();
    // Coming from the banner with a name already typed: start on the slogan step.
    $start = $errorStep ?? ((old('company', $name) !== '') ? 2 : 1);
@endphp
<div class="qb" data-qb data-start="{{ $start }}">
    <header class="qb__top">
        <div class="qb__brand">@include('partials.brand-mark')</div>
        <div class="qb__count">
            <span class="qb__timer" role="timer" aria-label="Time left: 3 minutes"><x-icon name="clock" /> <b data-qb-timer>03:00</b></span>
            <span class="visually-hidden" aria-live="polite" data-qb-count>Step {{ $start }} of 6</span>
        </div>
    </header>
    <div class="qb__bar" aria-hidden="true"><span data-qb-bar style="width: {{ round($start / 6 * 100) }}%"></span></div>

    <form class="qb__form" method="POST" action="{{ route('quick-brief.store') }}" novalidate data-qb-form>
        @csrf
        <input type="hidden" name="stage" value="{{ $old('stage', $stage) }}">
        <div class="qb__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <section class="qb__step" data-step="1" aria-labelledby="qb-t1">
            <p class="qb__kicker">Let's start</p>
            <h1 id="qb-t1" class="qb__title">Enter your company name</h1>
            <label class="visually-hidden" for="qb-company">Company or business name</label>
            <input class="qb__input @error('company') is-invalid @enderror" id="qb-company" name="company" type="text" maxlength="60" autocomplete="organization" placeholder="Company / business name" value="{{ $old('company', $name) }}" required @if($start === 1) autofocus @endif>
            @error('company')<p class="qb__error">{{ $message }}</p>@enderror
        </section>

        <section class="qb__step" data-step="2" aria-labelledby="qb-t2">
            <p class="qb__kicker">Optional</p>
            <h2 id="qb-t2" class="qb__title">Enter your slogan</h2>
            <label class="visually-hidden" for="qb-slogan">Slogan</label>
            <input class="qb__input" id="qb-slogan" name="slogan" type="text" maxlength="80" placeholder="Slogan (optional)" value="{{ $old('slogan') }}" @if($start === 2) autofocus @endif>
            @error('slogan')<p class="qb__error">{{ $message }}</p>@enderror
        </section>

        <section class="qb__step" data-step="3" aria-labelledby="qb-t3">
            <p class="qb__kicker">Optional</p>
            <h2 id="qb-t3" class="qb__title">Select your industry</h2>
            <label class="visually-hidden" for="qb-industry">Industry</label>
            <span class="qb__select">
                <select class="qb__input" id="qb-industry" name="industry">
                    <option value="">Select an industry (optional)</option>
                    @foreach ($industries as $ind)<option value="{{ $ind }}" @selected($old('industry') === $ind)>{{ $ind }}</option>@endforeach
                </select>
                <x-icon name="chevron-down" />
            </span>
            @error('industry')<p class="qb__error">{{ $message }}</p>@enderror
        </section>

        <section class="qb__step" data-step="4" aria-labelledby="qb-t4">
            <p class="qb__kicker">Optional</p>
            <h2 id="qb-t4" class="qb__title">Describe your business in five words</h2>
            <label class="visually-hidden" for="qb-keywords">Five words about your business</label>
            <input class="qb__input" id="qb-keywords" name="keywords" type="text" maxlength="120" placeholder="e.g. modern, trusted, friendly, bold, local" value="{{ $old('keywords') }}">
            @error('keywords')<p class="qb__error">{{ $message }}</p>@enderror
        </section>

        <section class="qb__step" data-step="5" aria-labelledby="qb-t5">
            <p class="qb__kicker">Where should we send your concepts?</p>
            <h2 id="qb-t5" class="qb__title">Enter your email address</h2>
            <label class="visually-hidden" for="qb-email">Email address</label>
            <input class="qb__input @error('email') is-invalid @enderror" id="qb-email" name="email" type="email" maxlength="190" autocomplete="email" inputmode="email" placeholder="Email address" value="{{ $old('email') }}" required>
            @error('email')<p class="qb__error">{{ $message }}</p>@enderror
            <p class="qb__note">We only use this to reply about your project. See our <a href="{{ route('legal.privacy-policy') }}">privacy policy</a>.</p>
        </section>

        <section class="qb__step" data-step="6" aria-labelledby="qb-t6">
            <p class="qb__kicker">Optional</p>
            <h2 id="qb-t6" class="qb__title">Enter your phone number</h2>
            <div class="qb__phone">
                <label class="visually-hidden" for="qb-country">Country</label>
                <span class="qb__select qb__select--cc">
                    <select class="qb__input" id="qb-country" name="country">
                        @foreach ($countries as $code => $label)<option value="{{ $code }}" @selected($old('country', 'US') === $code)>{{ $label }}</option>@endforeach
                    </select>
                    <x-icon name="chevron-down" />
                </span>
                <label class="visually-hidden" for="qb-phone">Phone number</label>
                <input class="qb__input @error('phone') is-invalid @enderror" id="qb-phone" name="phone" type="tel" maxlength="32" autocomplete="tel-national" placeholder="Phone number" value="{{ $old('phone') }}">
            </div>
            @error('phone')<p class="qb__error">{{ $message }}</p>@enderror
            @error('country')<p class="qb__error">{{ $message }}</p>@enderror
            <button class="qb__submit" type="submit">Send my brief <x-icon name="arrow-right" /></button>
        </section>

        <button class="qb__nav qb__nav--prev" type="button" data-qb-prev aria-label="Previous question"><x-icon name="arrow-left" /></button>
        <button class="qb__nav qb__nav--next" type="button" data-qb-next aria-label="Next question"><x-icon name="arrow-right" /></button>
    </form>
</div>
@endsection
