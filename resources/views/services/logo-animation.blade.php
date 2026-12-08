@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
@include('services.partials.landing', [
    'eyebrow' => 'Logo animation', 'headline' => 'Bring your logo to life in <span class="serif-i">motion.</span>',
    'lead' => 'Short HD animations for video intros, social posts, presentations and websites.',
    'art' => '<div class="anim-demo">'.$showcase->logo('hero-e').'</div>', 'ctaPrimary' => ['See animation packages', '#packages'], 'workCategory' => 'logo',
    'features' => [
        ['film', 'HD & Full HD', 'Delivered at 1920 × 1080 or higher, depending on your package.'],
        ['play', 'Made for video', 'Intros, outros, reels and presentation openers.'],
        ['sparkle', 'Sound options', 'Royalty-free music and sound effects on selected tiers.'],
        ['user', 'Dedicated animator', 'One animator works on your project from start to finish.'],
    ],
    'steps' => [['Upload your logo', 'Vector files work best.'], ['Choose a style', 'Template-based or custom.'], ['Animation', 'We animate and add sound.'], ['Delivery', 'MP4 and other formats.']],
])
@endsection
