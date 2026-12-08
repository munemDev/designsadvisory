@extends('layouts.app')
@section('content')
<section class="page-hero">
    <div class="container-wide">
        @include('partials.breadcrumbs')
        <p class="eyebrow">Contact</p>
        <h1>Let's talk about your brand.</h1>
    </div>
</section>
<section class="section pt-0">
    <div class="container-wide contact-grid">
        <div>
            <p class="lead mb-4">Questions about packages, a custom project or the logo maker? A real person reads every message.</p>
            <div class="contact-meta">
                <a href="mailto:{{ $brand['email'] }}"><span class="icon-wrap"><x-icon name="mail" /></span>{{ $brand['email'] }}</a>
                @if (! empty($brand['phone']))<a href="{{ \App\Support\Brand::phoneHref() }}"><span class="icon-wrap"><x-icon name="phone" /></span>{{ $brand['phone'] }}</a>@endif
                @if (! empty($brand['whatsapp']))<a href="https://wa.me/{{ preg_replace('/\D/', '', $brand['whatsapp']) }}" rel="noopener" target="_blank"><span class="icon-wrap"><x-icon name="whatsapp" /></span>WhatsApp</a>@endif
                @if (! empty($brand['address']))<div><span class="icon-wrap"><x-icon name="map-pin" /></span>{{ $brand['address'] }}</div>@endif
                <div><span class="icon-wrap"><x-icon name="clock" /></span>{{ $brand['hours'] }}</div>
            </div>
            <hr class="my-4">
            <p class="small text-muted mb-1">Looking for something specific?</p>
            <ul class="list-unstyled small d-grid gap-1">
                <li><a href="{{ route('faqs') }}">Read the FAQs</a></li>
                <li><a href="{{ route('brief.landing') }}">Start a custom logo brief</a></li>
                <li><a href="{{ route('designers.index') }}">Apply as a designer</a></li>
            </ul>
        </div>
        <div class="form-card">
            <x-lead-form type="contact" prefix="ct-" :package="request('package')" />
        </div>
    </div>
</section>
@endsection
