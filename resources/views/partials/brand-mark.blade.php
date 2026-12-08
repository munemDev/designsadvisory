<a class="brand-mark" href="{{ route('home') }}" aria-label="{{ $brand['name'] }} — home">
    @if (! empty($brand['logo']))
        <img src="{{ asset($brand['logo']) }}" alt="{{ $brand['name'] }}" width="140" height="36">
    @else
        <span class="brand-mark__dot" aria-hidden="true"></span>
        <span>{{ $brand['name'] }}</span>
    @endif
</a>
