@extends('layouts.app')
@section('content')
@php $img = fn (string $p) => asset('assets/images/site/'.$p); @endphp
<section class="qt">
    <div class="container-site">
        <div class="qt__head">
            <p class="qt__pill"><span></span> Brief received · Thanks, {{ $brief->business_name }}</p>
            <h1 class="qt__title">Thank you, <span>how would you like to proceed?</span></h1>
            <p class="qt__lead">We have your project details and will reply within one working day. A confirmation is on its way to {{ $brief->contact_email }}. Until then, pick your next step.</p>
        </div>
        <div class="qt__grid">
            <a class="qt__card" href="{{ route('contact') }}">
                <span class="qt__media"><img src="{{ $img('help/contact-desk.webp') }}" alt="" width="1600" height="1000" loading="lazy"></span>
                <span class="qt__body">
                    <strong>Talk to our team</strong>
                    <small>Share your design ideas with one of our designers and we'll shape the logo you have in mind.</small>
                    <span class="qt__btn">Contact us <x-icon name="arrow-right" /></span>
                </span>
            </a>
            <a class="qt__card" href="{{ route('pricing') }}">
                <span class="qt__media"><img src="{{ $img('svc/branding.webp') }}" alt="" width="1400" height="1050" loading="lazy"></span>
                <span class="qt__body">
                    <strong>Pricing packages</strong>
                    <small>Budget-friendly packages for startups and growing businesses of every size.</small>
                    <span class="qt__btn">View pricing <x-icon name="arrow-right" /></span>
                </span>
            </a>
            <a class="qt__card" href="{{ route('portfolio.index') }}">
                <span class="qt__media"><img src="{{ $img('svc/logo-design.webp') }}" alt="" width="1400" height="1050" loading="lazy"></span>
                <span class="qt__body">
                    <strong>Creative portfolio</strong>
                    <small>See logo projects we've designed for customers who wanted their brand to stand out.</small>
                    <span class="qt__btn">Visit portfolio <x-icon name="arrow-right" /></span>
                </span>
            </a>
        </div>
    </div>
</section>
@endsection
