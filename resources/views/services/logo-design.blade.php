@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
@include('services.partials.landing', [
    'eyebrow' => 'Custom logo design', 'headline' => 'Original logos, drawn by <span class="serif-i">real designers.</span>',
    'lead' => 'Tell us about your business in a short brief. A professional designer creates original concepts and refines them with you until they are right.',
    'art' => $showcase->scene('business-card', 'hero-c'), 'ctaPrimary' => ['Start your brief', route('brief.landing')], 'workCategory' => 'logo',
    'features' => [
        ['pen', 'Original concepts', 'Every concept is created from scratch for your brief — never a resold template.'],
        ['refresh', 'Revisions included', 'Each package states its revision allowance, from 3 to unlimited.'],
        ['download', 'Print & web files', 'Vector and high-resolution files, depending on your package.'],
        ['shield', 'Full ownership', 'Once paid, the final logo is yours to use anywhere.'],
    ],
    'steps' => [['Brief', 'Eight short steps — or skip it and we call you.'], ['Concepts', 'Your designer shares first ideas.'], ['Revisions', 'Refine colours, type and details.'], ['Files', 'Download final files from your account.']],
])
@endsection
