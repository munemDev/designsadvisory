@extends('layouts.app')
@section('no_footer', true)

@section('content')
<div class="wizard">
    @include('logo-maker.partials.progress', ['current' => 1])
    <div class="wizard__body">
        <div class="container-wide">
            <div class="row g-5 align-items-start">
                <div class="col-lg-7 step-enter">
                    <p class="eyebrow">Online logo maker</p>
                    <h1 class="wizard__title">Let's start with your business.</h1>
                    <p class="lead mb-4">We use these details in every concept — so you will see your real logo, not a placeholder.</p>

                    <form method="POST" action="{{ route('logo-maker.start.store') }}" class="field-stack" novalidate>
                        @csrf
                        @if ($style)<input type="hidden" name="style" value="{{ $style }}">@endif
                        <div>
                            <label class="form-label fw-bold" for="m-name">Business name <span class="text-danger" aria-hidden="true">*</span></label>
                            <input class="form-control form-control-lg @error('name') is-invalid @enderror" id="m-name" name="name" maxlength="60" required autocomplete="organization" value="{{ old('name', $name) }}" aria-describedby="m-name-help @error('name') m-name-err @enderror" autofocus>
                            <div id="m-name-help" class="form-text">Up to 60 characters. You can change it later in the editor.</div>
                            @error('name')<div id="m-name-err" class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label fw-bold" for="m-slogan">Slogan <span class="fw-normal text-muted">(optional)</span></label>
                            <input class="form-control @error('slogan') is-invalid @enderror" id="m-slogan" name="slogan" maxlength="80" value="{{ old('slogan', $state['slogan'] ?? '') }}">
                            @error('slogan')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label fw-bold" for="m-industry">Industry <span class="fw-normal text-muted">(recommended)</span></label>
                            <select class="form-select @error('industry') is-invalid @enderror" id="m-industry" name="industry" aria-describedby="m-industry-help">
                                <option value="">Choose your industry…</option>
                                @foreach ($industries as $ind)
                                    <option value="{{ $ind->slug }}" @selected(old('industry', $state['industry'] ?? '') === $ind->slug)>{{ $ind->name }}</option>
                                @endforeach
                            </select>
                            <div id="m-industry-help" class="form-text">Helps us suggest relevant icons.</div>
                            @error('industry')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label fw-bold" for="m-keywords">Keywords <span class="fw-normal text-muted">(optional)</span></label>
                            <input class="form-control" id="m-keywords" name="keywords" maxlength="120" placeholder="e.g. coffee, mountain, growth" value="{{ old('keywords', $state['keywords'] ?? '') }}">
                            @error('keywords')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <button class="btn btn-primary btn-lg" type="submit">Continue <x-icon name="arrow-right" class="icon-arrow" /></button>
                            <span class="small text-muted">No account needed to start.</span>
                        </div>
                    </form>
                </div>
                <aside class="col-lg-5">
                    <div class="form-card">
                        <h2 class="h5">Rather work with a designer?</h2>
                        <p class="text-muted mb-3">Fill in a short brief and a professional designer will create original concepts just for you.</p>
                        <a class="btn btn-outline-ink" href="{{ route('brief.landing') }}">Get a custom logo <x-icon name="arrow-right" /></a>
                        <hr class="my-4">
                        <ul class="check-list small mb-0">
                            <li><x-icon name="check" /> Concepts use your name, fonts and colours</li>
                            <li><x-icon name="check" /> Edit layout, icon, type and spacing</li>
                            <li><x-icon name="check" /> Preview on cards, signs and social</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
