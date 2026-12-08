@extends('layouts.app')
@section('content')
<section class="section"><div class="container-narrow text-center">
    <p class="eyebrow">Error @yield('code')</p>
    <h1>@yield('message')</h1>
    @if (isset($exception) && $exception->getMessage() && in_array((int) trim(View::yieldContent('code')), [403, 409, 422], true))<p class="lead">{{ $exception->getMessage() }}</p>@endif
    <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
        <a class="btn btn-primary btn-lg" href="{{ route('home') }}">Go to the homepage</a>
        <a class="btn btn-outline-ink btn-lg" href="{{ route('contact') }}">Contact us</a>
    </div>
</div></section>
@endsection
