@php($crumbs = \App\Support\Seo::resolve()['breadcrumbs'])
@if (count($crumbs) > 1)
<nav aria-label="Breadcrumb">
    <ol class="breadcrumb">
        @foreach ($crumbs as $c)
            @if ($loop->last)
                <li class="breadcrumb-item active" aria-current="page">{{ $c[0] }}</li>
            @elseif (! empty($c[1]))
                <li class="breadcrumb-item"><a href="{{ $c[1] }}">{{ $c[0] }}</a></li>
            @else
                <li class="breadcrumb-item">{{ $c[0] }}</li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
