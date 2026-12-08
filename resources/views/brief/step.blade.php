@extends('layouts.app')
@section('no_footer', true)
@section('content')
<form class="wizard" method="POST" action="{{ route('brief.step.save', [$brief, $step->number]) }}" enctype="multipart/form-data" data-module="brief" novalidate>
    @csrf
    <input type="hidden" name="intent" value="next">
    <button type="submit" name="intent" value="next" class="visually-hidden" tabindex="-1" aria-hidden="true">Continue</button>
    @include('brief.partials.progress', ['current' => $step->number])
    <div class="wizard__body">
        <div class="container-wide step-enter">
            <div class="row g-5">
                <div class="col-lg-8">
                    <p class="eyebrow">{{ $brief->business_name ?: 'Your logo brief' }}</p>
                    <h1 class="wizard__title">{{ $step->title }}</h1>
                    @if ($step->intro)<p class="lead mb-4">{{ $step->intro }}</p>@endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert" tabindex="-1" data-error-summary>
                            <strong>Please check {{ $errors->count() === 1 ? 'one answer' : $errors->count().' answers' }}:</strong>
                            <ul class="mb-0">@foreach ($errors->keys() as $k)<li><a href="#bf-{{ \Illuminate\Support\Str::before($k, '.') }}">{{ $errors->first($k) }}</a></li>@endforeach</ul>
                        </div>
                    @endif
                    <div class="field-stack">
                        @foreach ($step->fields as $f)
                            @include('brief.partials.field', ['f' => $f])
                        @endforeach
                        @if ($step->key === 'contact')
                            <x-form.consents prefix="bf-" :sms="old('sms_consent', $answers['sms_consent'] ?? false)" :email="old('email_consent', $answers['email_consent'] ?? false)" />
                        @endif
                    </div>
                </div>
                <aside class="col-lg-4">
                    <div class="form-card position-sticky" style="top:calc(var(--header-h) + 1rem)">
                        @if ($brief->package)
                            <p class="small text-muted mb-1">Selected package</p>
                            <p class="fw-bold mb-3">{{ $brief->package->category?->name }} — {{ $brief->package->name }} ({{ $brief->package->price() }})</p>
                        @endif
                        <p class="small mb-2"><strong>Your answers save on every step.</strong> You can leave and come back to this brief from this browser{{ auth()->check() ? ' or your account' : '' }}.</p>
                        <button class="btn btn-sm btn-outline-ink" type="submit" name="intent" value="draft" formnovalidate>Save draft</button>
                        <hr>
                        <p class="small text-muted mb-2">Prefer to talk it through?</p>
                        <a class="btn btn-sm btn-link p-0" href="{{ route('brief.skip', $brief) }}">Skip the brief — we'll contact you</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    <div class="wizard__nav">
        <div class="container-wide wizard__nav-inner">
            @if ($steps->first()->number !== $step->number)
                <button class="btn btn-outline-ink" type="submit" name="intent" value="back" formnovalidate><x-icon name="arrow-left" /> Back</button>
            @else
                <span></span>
            @endif
            <button class="btn btn-primary btn-lg" type="submit" name="intent" value="next">{{ $steps->last()->number === $step->number ? 'Review brief' : 'Continue' }} <x-icon name="arrow-right" class="icon-arrow" /></button>
        </div>
    </div>
</form>
@endsection
