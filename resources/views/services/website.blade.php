@extends('layouts.app')
@section('content')
@php($art = '<svg viewBox="0 0 600 400" xmlns="http://www.w3.org/2000/svg"><rect width="600" height="400" fill="#F4EFE7"/><rect x="40" y="40" width="520" height="320" rx="14" fill="#fff" stroke="#E4DCD0"/><rect x="40" y="40" width="520" height="34" rx="14" fill="#14110F"/><circle cx="62" cy="57" r="5" fill="#FF4D2E"/><circle cx="80" cy="57" r="5" fill="#F7C548"/><circle cx="98" cy="57" r="5" fill="#2BA84A"/><rect x="70" y="100" width="220" height="22" rx="4" fill="#14110F"/><rect x="70" y="132" width="180" height="12" rx="4" fill="#B9AFA3"/><rect x="70" y="152" width="200" height="12" rx="4" fill="#B9AFA3"/><rect x="70" y="182" width="110" height="34" rx="17" fill="#FF4D2E"/><rect x="320" y="96" width="210" height="150" rx="10" fill="#2E5BFF" opacity=".9"/><rect x="70" y="250" width="140" height="80" rx="8" fill="#F4EFE7"/><rect x="230" y="250" width="140" height="80" rx="8" fill="#F4EFE7"/><rect x="390" y="250" width="140" height="80" rx="8" fill="#F4EFE7"/></svg>')
@include('services.partials.landing', [
    'eyebrow' => 'Website design & development', 'headline' => 'Websites that work as hard as <span class="serif-i">you do.</span>',
    'lead' => 'Static, dynamic, e-commerce and portal websites designed around your brand, built responsive and handed over with full ownership.',
    'art' => $art, 'ctaPrimary' => ['Choose a website package', '#packages'], 'workCategory' => 'web',
    'features' => [
        ['browser', 'Responsive by default', 'Layouts designed for phones, tablets and large screens.'],
        ['bolt', 'Fast & accessible', 'Lean, standards-based builds with good accessibility practice.'],
        ['cart', 'E-commerce ready', 'Product catalogues, carts and payment integration on e-commerce tiers.'],
        ['shield', '100% ownership', 'The finished website and its files belong to you.'],
    ],
    'steps' => [['Discovery', 'Goals, pages and features.'], ['Design', 'Homepage and key templates.'], ['Build', 'Development and content entry.'], ['Launch', 'Testing, go-live and handover.']],
])
@endsection
