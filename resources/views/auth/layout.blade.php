@extends('layouts.app')
@section('content')
<section class="section"><div class="container-narrow" style="max-width:480px">
    <div class="auth-card">
        <h1 class="h3 mb-1">@yield('auth_title')</h1>
        @hasSection('auth_lead')<p class="text-muted mb-4">@yield('auth_lead')</p>@endif
        @yield('auth_body')
    </div>
</div></section>
@endsection
