@extends('layouts.app')
@section('no_footer', true)
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush

@section('content')
<form class="wizard" method="POST" action="{{ route('logo-maker.preferences.store') }}" data-module="maker-preferences">
    @csrf
    @include('logo-maker.partials.progress', ['current' => 2, 'back' => route('logo-maker.start')])
    <div class="wizard__body">
        <div class="container-wide step-enter">
            <p class="eyebrow">Designing for “{{ $business['name'] }}”</p>
            <h1 class="wizard__title">What should your logo feel like?</h1>
            <p class="lead mb-5">Everything here is optional — choose as much or as little as you like.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <fieldset class="field-block mb-5">
                <legend>Logo styles <span class="fw-normal text-muted small">— up to 3</span></legend>
                <div class="choice-grid" data-max="3">
                    @foreach ($styles as $s)
                        <label class="choice">
                            <input type="checkbox" name="styles[]" value="{{ $s->slug }}" @checked(in_array($s->slug, old('styles', $prefs['styles'] ?? [])))>
                            <span class="choice__body"><strong>{{ $s->name }}</strong><small>{{ $s->summary }}</small></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="field-block mb-5">
                <legend>Icon themes <span class="fw-normal text-muted small">— up to 4</span></legend>
                <div class="chip-group" data-max="4">
                    @foreach ($icons as $k => $label)
                        <label class="chip"><input type="checkbox" name="icons[]" value="{{ $k }}" @checked(in_array($k, old('icons', $prefs['icons'] ?? [])))><span>{{ $label }}</span></label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="field-block mb-5">
                <legend>Personality <span class="fw-normal text-muted small">— up to 4</span></legend>
                <div class="chip-group" data-max="4">
                    @foreach ($personality as $k => $label)
                        <label class="chip"><input type="checkbox" name="personality[]" value="{{ $k }}" @checked(in_array($k, old('personality', $prefs['personality'] ?? [])))><span>{{ $label }}</span></label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="field-block mb-5">
                <legend>Colours <span class="fw-normal text-muted small">— up to 4</span></legend>
                <div class="chip-group" data-max="4">
                    @foreach ($colors as $k => $hex)
                        <label class="chip"><input type="checkbox" name="colors[]" value="{{ $k }}" @checked(in_array($k, old('colors', $prefs['colors'] ?? [])))><span><i style="width:14px;height:14px;border-radius:50%;background:{{ $hex }};display:inline-block" aria-hidden="true"></i>{{ ucfirst($k) }}</span></label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="field-block mb-4">
                <legend>Typography</legend>
                <div class="choice-grid">
                    @php($sampleFont = ['sans' => 'montserrat-bold', 'serif' => 'playfair-display-bold', 'display' => 'bebas-neue', 'modern' => 'quicksand-semibold', 'script' => 'pacifico'])
                    @foreach ($fonts as $k => [$label, $hint])
                        <label class="choice">
                            <input type="checkbox" name="fonts[]" value="{{ $k }}" @checked(in_array($k, old('fonts', $prefs['fonts'] ?? [])))>
                            <span class="choice__body">
                                <span style="font-family:'LF-{{ $sampleFont[$k] }}';font-size:1.75rem;line-height:1.1">{{ \Illuminate\Support\Str::limit($business['name'], 14, '') }}</span>
                                <strong>{{ $label }}</strong><small>{{ $hint }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <p class="small text-muted" data-limit-msg aria-live="polite"></p>
        </div>
    </div>
    <div class="wizard__nav">
        <div class="container-wide wizard__nav-inner">
            <button class="btn btn-link text-muted" type="submit" name="skip" value="1">Skip — show me concepts</button>
            <button class="btn btn-primary btn-lg" type="submit">Generate my logos <x-icon name="arrow-right" class="icon-arrow" /></button>
        </div>
    </div>
</form>
@endsection
