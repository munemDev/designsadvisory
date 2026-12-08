{{-- Shared service landing. Vars: $service, $eyebrow, $headline, $lead, $art (html), $ctaPrimary [label,url], $features [[icon,title,text]], $steps [[title,text]], $categories, $work, $faqs, $workCategory --}}
<section class="page-hero">
    <div class="container-wide page-hero--split">
        <div>
            @include('partials.breadcrumbs')
            <p class="eyebrow">{{ $eyebrow }}</p>
            <h1>{!! $headline !!}</h1>
            <p class="lead">{{ $lead }}</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-primary btn-lg" href="{{ $ctaPrimary[1] }}">{{ $ctaPrimary[0] }} <x-icon name="arrow-right" class="icon-arrow" /></a>
                <a class="btn btn-outline-ink btn-lg" href="#packages">See packages</a>
            </div>
        </div>
        @php($photo = ['logo-design' => 'portfolio/work/logo-design/latin-quarter-logo.webp', 'website-design' => 'portfolio/work/website-design/final-touch-website.webp', 'branding' => 'portfolio/work/branding/panchos-business-cards.webp'][$service->slug ?? ''] ?? null)
        @if ($photo)
            <figure class="service-hero-media reveal"><img src="{{ asset('assets/images/'.$photo) }}" alt="" width="1200" height="900" fetchpriority="high"></figure>
        @else
            <div class="media-frame reveal" aria-hidden="true">{!! $art !!}</div>
        @endif
    </div>
</section>

@if (! empty($features))
<section class="section section--white">
    <div class="container-wide">
        <div class="section-head"><p class="eyebrow">What you get</p><h2>{{ $featuresTitle ?? 'Everything included' }}</h2></div>
        <div class="feature-cards" data-stagger>
            @foreach ($features as [$icon, $title, $text])
                <div class="feature-card"><x-icon :name="$icon" /><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if (! empty($steps))
<section class="section section--dark">
    <div class="container-wide">
        <div class="section-head"><p class="eyebrow">Process</p><h2 class="text-white">How it works</h2></div>
        <div class="process">
            @foreach ($steps as [$t, $d])<div class="process__step"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach
        </div>
    </div>
</section>
@endif

<section class="section section--tint" id="packages" style="scroll-margin-top:var(--header-h)" aria-labelledby="pk-title">
    <div class="container-wide">
        <div class="section-head section-head--center"><p class="eyebrow">Packages</p><h2 id="pk-title">Choose your package</h2><p class="lead">Prices are confirmed on our server at checkout.</p></div>
        @if ($categories->isEmpty())
            <div class="empty-state">Packages for this service are quoted individually. <button type="button" class="btn btn-link p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="quote" data-service="{{ $service->slug }}" data-title="Request a quote">Request a quote</button>.</div>
        @else
            @include('partials.price-section', ['categories' => $categories])
        @endif
    </div>
</section>

@include('partials.work-grid', ['work' => $work, 'category' => $workCategory ?? null])

@if ($faqs->isNotEmpty())
<section class="section" aria-labelledby="sfaq">
    <div class="container-narrow">
        <div class="section-head"><p class="eyebrow">FAQs</p><h2 id="sfaq">Questions, answered</h2></div>
        @include('partials.faq-list', ['faqs' => $faqs, 'id' => 'service-faq'])
    </div>
</section>
@endif

<section class="section pt-0">
    <div class="container-wide"><div class="cta-band">
        <div>
            <h2 class="mb-3">Have a project in mind?</h2>
            <p class="lead mb-4">Tell us what you need and we will recommend the right package.</p>
            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="discuss" data-service="{{ $service->slug }}" data-title="Discuss your {{ strtolower($service->name) }} project">Discuss your project</button>
        </div>
    </div></div>
</section>
