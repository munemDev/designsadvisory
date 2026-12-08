@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
<section class="page-hero">
    <div class="container-wide">
        @include('partials.breadcrumbs')
        <p class="eyebrow">How it works</p>
        <h1>Two ways to a logo you love.</h1>
        <p class="lead">Design it yourself in the browser, or brief a professional designer. You can switch at any point.</p>
    </div>
</section>

<section class="section section--white" aria-labelledby="diy-title">
    <div class="container-wide row g-5">
        <div class="col-lg-5">
            <p class="eyebrow">Path 1 · Online logo maker</p>
            <h2 id="diy-title">Do it yourself, in minutes.</h2>
            <p class="lead">Free to design and preview. Pay only when you want the final files.</p>
            <a class="btn btn-primary btn-lg mt-2" href="{{ route('logo-maker.start') }}">Open the logo maker</a>
        </div>
        <div class="col-lg-7">
            <ol class="timeline">
                <li class="timeline__item"><h3>Enter your business name</h3><p>Add a slogan, industry and keywords so we can suggest relevant icons.</p></li>
                <li class="timeline__item"><h3>Choose your preferences</h3><p>Logo styles, icon themes, personality, colours and type — or skip straight to ideas.</p></li>
                <li class="timeline__item"><h3>Explore concepts</h3><p>Filter by layout and colour, favourite the ones you like and load more as you go.</p></li>
                <li class="timeline__item"><h3>Customise in the editor</h3><p>Change text, fonts, icons, colours, spacing and layout with undo and redo. Your work saves automatically.</p></li>
                <li class="timeline__item"><h3>Preview on mockups</h3><p>See your logo on cards, letterheads, websites, signs, packaging and apparel.</p></li>
                <li class="timeline__item"><h3>Choose a package & download</h3><p>Files unlock as soon as your payment is confirmed.</p></li>
            </ol>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="custom-title">
    <div class="container-wide row g-5">
        <div class="col-lg-5">
            <p class="eyebrow">Path 2 · Custom design</p>
            <h2 id="custom-title">Work with a designer.</h2>
            <p class="lead">Original concepts drawn for your business, with revisions included in every package.</p>
            <a class="btn btn-outline-ink btn-lg mt-2" href="{{ route('brief.landing') }}">Start a brief</a>
        </div>
        <div class="col-lg-7">
            <ol class="timeline">
                <li class="timeline__item"><h3>Fill in a short brief</h3><p>Eight quick steps about your business, style, colours and audience. Save a draft at any time — or skip it and we will call you.</p></li>
                <li class="timeline__item"><h3>Choose a package</h3><p>Concept count, revisions, file types and delivery time are listed on every package.</p></li>
                <li class="timeline__item"><h3>Receive concepts</h3><p>Your designer shares first concepts within the package delivery time.</p></li>
                <li class="timeline__item"><h3>Refine</h3><p>Request changes until you are happy, within your package's revision allowance.</p></li>
                <li class="timeline__item"><h3>Get your files</h3><p>Final files appear in your account, ready to download.</p></li>
            </ol>
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container-narrow text-center">
        <h2>Still deciding?</h2>
        <p class="lead">Compare all packages or ask us a question.</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center"><a class="btn btn-ink btn-lg" href="{{ route('pricing') }}">See pricing</a><a class="btn btn-outline-ink btn-lg" href="{{ route('faqs') }}">Read the FAQs</a></div>
    </div>
</section>
@endsection
