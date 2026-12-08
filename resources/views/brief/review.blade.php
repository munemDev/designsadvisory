@extends('layouts.app')
@section('no_footer', true)
@section('content')
<div class="wizard">
    @include('brief.partials.progress', ['current' => $steps->max('number') + 1])
    <div class="wizard__body"><div class="container-wide step-enter">
        <p class="eyebrow">Almost done</p>
        <h1 class="wizard__title">Review your brief.</h1>
        <p class="lead mb-4">Check your answers, then send the brief to our design team.</p>
        @if ($incomplete)
            <div class="alert alert-warning" role="alert">Some required answers are missing in <a href="{{ route('brief.step', [$brief, $incomplete->number]) }}">“{{ $incomplete->title }}”</a>.</div>
        @endif
        <div class="row g-4">
            <div class="col-lg-8 d-grid gap-3">
                @foreach ($steps as $s)
                    <section class="panel">
                        <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h5 mb-0">{{ $s->title }}</h2><a class="small fw-bold" href="{{ route('brief.step', [$brief, $s->number]) }}">Edit<span class="visually-hidden"> {{ $s->title }}</span></a></div>
                        <dl class="row small mb-0">
                            @foreach ($labels[$s->number] ?? [] as [$label, $val])
                                <dt class="col-sm-4 text-muted fw-semibold">{{ $label }}</dt><dd class="col-sm-8">{{ $val ?? '—' }}</dd>
                            @endforeach
                            @if ($s->key === 'inspiration' && $brief->attachments->isNotEmpty())
                                <dt class="col-sm-4 text-muted fw-semibold">Uploads</dt><dd class="col-sm-8">{{ $brief->attachments->pluck('original_name')->implode(', ') }}</dd>
                            @endif
                        </dl>
                    </section>
                @endforeach
            </div>
            <aside class="col-lg-4">
                <form class="form-card position-sticky" style="top:calc(var(--header-h) + 1rem)" method="POST" action="{{ route('brief.submit', $brief) }}" data-once>
                    @csrf
                    @if ($brief->package)<p class="small mb-3">Package: <strong>{{ $brief->package->name }}</strong> ({{ $brief->package->price() }}) — you'll confirm your order next.</p>
                    @else<p class="small mb-3">You can choose a package after sending your brief.</p>@endif
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('confirm') is-invalid @enderror" type="checkbox" id="rv-confirm" name="confirm" value="1">
                        <label class="form-check-label" for="rv-confirm">My brief is ready to send to the design team.</label>
                        @error('confirm')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary btn-lg w-100" type="submit" @disabled($incomplete)>Send brief</button>
                </form>
            </aside>
        </div>
    </div></div>
</div>
@endsection
