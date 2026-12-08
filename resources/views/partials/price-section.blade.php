{{-- Tabbed package categories. $categories, optional $query (extra checkout params), $hash (bool: sync URL hash) --}}
@if ($categories->isNotEmpty())
<div class="price-tabs-wrap d-flex justify-content-center">
    <ul class="nav price-tabs" role="tablist" data-price-tabs="{{ ! empty($hash) ? 'hash' : '' }}">
        @foreach ($categories as $i => $cat)
            <li class="nav-item" role="presentation"><button class="nav-link @if($i === 0) active @endif" id="tab-{{ $cat->slug }}" data-bs-toggle="tab" data-bs-target="#{{ $cat->slug }}" type="button" role="tab" aria-controls="{{ $cat->slug }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $cat->name }}</button></li>
        @endforeach
    </ul>
</div>
<div class="tab-content">
    @foreach ($categories as $i => $cat)
        <div class="tab-pane fade @if($i === 0) show active @endif" id="{{ $cat->slug }}" role="tabpanel" aria-labelledby="tab-{{ $cat->slug }}" tabindex="0">
            @if ($cat->description)<h2 class="price-pane__title">{{ $cat->description }}</h2>@endif
            @if ($cat->tagline)<p class="text-center text-muted mb-4">{{ $cat->tagline }}</p>@endif
            <div class="price-grid @if($cat->activePackages->count() === 1) price-grid--single @endif">
                @foreach ($cat->activePackages as $p)
                    <x-package-card :package="$p" :query="$query ?? []" />
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endif
