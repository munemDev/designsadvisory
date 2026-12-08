@extends('layouts.app')
@section('content')
<section class="page-hero">
    <div class="container-wide page-hero--split">
        <div>
            @include('partials.breadcrumbs')
            <p class="eyebrow">Custom logo design</p>
            <h1>Tell us about your business. We'll design the rest.</h1>
            <p class="lead">A short brief — about {{ $steps->count() }} quick steps — gives your designer everything they need. Your answers save as you go.</p>
            <form class="form-card mt-4" method="POST" action="{{ route('brief.create') }}">
                @csrf
                @if ($package)
                    <input type="hidden" name="package" value="{{ $package->slug }}">
                    <p class="small mb-3"><x-icon name="check" /> Package: <strong>{{ $package->category?->name }} — {{ $package->name }}</strong> ({{ $package->price() }})</p>
                @endif
                <label class="form-label fw-bold" for="bl-name">Business name</label>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <input class="form-control form-control-lg" id="bl-name" name="business_name" maxlength="60" autocomplete="organization" placeholder="e.g. Northwind Coffee" value="{{ old('business_name') }}">
                    <button class="btn btn-primary btn-lg text-nowrap" type="submit">Start my brief</button>
                </div>
                @error('business_name')<div class="field-error">{{ $message }}</div>@enderror
                <p class="small text-muted mt-2 mb-0">No account needed. You choose a package at the end (or now, from <a href="{{ route('pricing') }}#logo-packages">pricing</a>).</p>
            </form>
            @if ($drafts->isNotEmpty())
                <div class="notice mt-3" role="status">
                    <strong>Continue where you left off:</strong>
                    @foreach ($drafts as $d)
                        <a class="d-block" href="{{ route('brief.step', [$d, $d->current_step]) }}">{{ $d->business_name ?: 'Untitled brief' }} — saved {{ $d->updated_at->diffForHumans() }}</a>
                    @endforeach
                </div>
            @endif
        </div>
        <ol class="timeline">
            @foreach ($steps as $s)<li class="timeline__item"><h3>{{ $s->title }}</h3>@if($s->intro)<p>{{ $s->intro }}</p>@endif</li>@endforeach
        </ol>
    </div>
</section>
@endsection
