@extends('layouts.app')
@section('content')
<section class="page-hero">
    <div class="container-wide">
        @include('partials.breadcrumbs')
        <p class="eyebrow">Help centre</p>
        <h1>Frequently asked questions.</h1>
        <p class="lead">Can't find what you need? <a href="{{ route('contact') }}">Contact our team</a>.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container-wide row g-5">
        <nav class="col-lg-3" aria-label="FAQ topics">
            <ul class="list-unstyled d-grid gap-2 position-sticky" style="top:calc(var(--header-h) + 1rem)">
                @foreach ($groups as $key => $label)
                    @if ($faqs->has($key))<li><a class="fw-bold text-decoration-none" href="#faq-{{ $key }}">{{ $label }}</a></li>@endif
                @endforeach
            </ul>
        </nav>
        <div class="col-lg-9 d-grid gap-5">
            @forelse ($groups as $key => $label)
                @if ($faqs->has($key))
                    <section id="faq-{{ $key }}" aria-labelledby="faq-{{ $key }}-h" style="scroll-margin-top:calc(var(--header-h) + 1rem)">
                        <h2 class="h3 mb-3" id="faq-{{ $key }}-h">{{ $label }}</h2>
                        @include('partials.faq-list', ['faqs' => $faqs[$key], 'id' => 'faq-'.$key.'-list'])
                    </section>
                @endif
            @empty
            @endforelse
            @if ($faqs->isEmpty())<div class="empty-state">No FAQs have been published yet.</div>@endif
        </div>
    </div>
</section>
@endsection
