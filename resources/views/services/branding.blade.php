@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
@include('services.partials.landing', [
    'eyebrow' => 'Branding kits', 'headline' => 'Your logo, <span class="serif-i">everywhere</span> it needs to be.',
    'lead' => 'Business cards, letterheads, social media, signage and more — designed to match your logo so your brand looks consistent at every touchpoint.',
    'art' => $showcase->scene('packaging', 'hero-a'), 'ctaPrimary' => ['See branding kits', '#packages'], 'workCategory' => 'branding',
    'features' => [
        ['card', 'Stationery', 'Business cards, letterheads, envelopes and invoices.'],
        ['share', 'Social media', 'Profile images, covers and post templates.'],
        ['layers', 'Brand assets', 'Signage, packaging, apparel and merchandise designs.'],
        ['palette', 'Consistency', 'Colour codes and type choices applied the same way everywhere.'],
    ],
    'steps' => [['Share your logo', 'Or create one with us first.'], ['Layouts', 'We design each item in the kit.'], ['Revisions', 'Refine until it is right.'], ['Print-ready files', 'Download from your account.']],
])
@endsection
