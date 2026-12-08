@props(['package', 'limit' => 7, 'compact' => false, 'query' => []])
@php
    $features = $package->features;
    $visible = $features->take($limit);
    $hidden = $features->slice($limit);
    $featured = $package->is_featured;
    $isBundle = $package->category?->kind === 'bundle' && ! ($package->meta['list_features'] ?? false);
    $guarantees = $package->meta['guarantees'] ?? [];
    $quote = $package->meta['quote_required'] ?? false;
    $listId = 'pf-'.$package->id.'-'.\Illuminate\Support\Str::random(4);
@endphp
<article {{ $attributes->merge(['class' => 'price-card'.($featured ? ' price-card--featured' : '')]) }}>
    @if ($package->badge || $featured)
        <span class="price-card__badge">{{ $package->badge ?: 'Recommended' }}</span>
    @endif
    <h3 class="price-card__name">{{ $package->name }}</h3>
    <div class="price-card__price">
        @if ($package->price_is_starting)<small>Starting from</small>@endif
        <strong>{{ $package->price() }}</strong>
        @if ($package->compareAt())<s aria-label="Was {{ $package->compareAt() }}">{{ $package->compareAt() }}</s>@endif
        @if ($package->tagline)<small class="price-card__sub">{{ $package->tagline }}</small>@endif
    </div>
    @if (! empty($package->meta['tagline']))<p class="price-card__tagline">{{ $package->meta['tagline'] }}</p>@endif
    @if ($package->delivery_time || $package->revisions)
        <div class="price-card__meta">
            @if ($package->delivery_time)<span><x-icon name="clock" /> {{ $package->delivery_time }}</span>@endif
            @if ($package->revisions)<span><x-icon name="refresh" /> {{ $package->revisions }}</span>@endif
        </div>
    @endif
    @if ($isBundle && $package->bundleItems->isNotEmpty())
        <ul class="bundle-parts">
            @foreach ($package->bundleItems as $part)
                <li><span>{{ $part->label }}</span>@if($part->value_cents)<span>{{ \App\Support\Money::format($part->value_cents) }}</span>@endif</li>
            @endforeach
        </ul>
    @else
        <ul class="price-card__features">
            @php($group = null)
            @foreach ($visible as $f)
                @if ($f->group && $f->group !== $group)
                    @php($group = $f->group)<li><h4>{{ $group }}</h4></li>
                @endif
                <li><x-icon name="check" /> <span>{{ $f->label }}</span></li>
            @endforeach
        </ul>
        @if ($hidden->isNotEmpty())
            <ul class="price-card__features price-card__more" id="{{ $listId }}">
                @foreach ($hidden as $f)
                    @if ($f->group && $f->group !== $group)
                        @php($group = $f->group)<li><h4>{{ $group }}</h4></li>
                    @endif
                    <li><x-icon name="check" /> <span>{{ $f->label }}</span></li>
                @endforeach
            </ul>
            <button type="button" class="price-card__toggle" data-features-toggle aria-expanded="false" aria-controls="{{ $listId }}" data-more="+ {{ $hidden->count() }} more features">+ {{ $hidden->count() }} more features</button>
        @endif
    @endif
    @if ($guarantees)
        <ul class="price-card__guarantees">@foreach ($guarantees as $g)<li><x-icon name="shield" /> {{ $g }}</li>@endforeach</ul>
    @endif
    <div class="price-card__actions">
        @if ($quote)
            <button type="button" class="btn {{ $featured ? 'btn-primary' : 'btn-ink' }}" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="quote" data-package="{{ $package->slug }}" data-service="website-design" data-title="Request a quote — {{ $package->name }}">Request a quote</button>
            <a class="btn btn-sm btn-link fw-bold" href="{{ route('checkout.show', $package) }}">Order at starting price</a>
        @else
            <a class="btn {{ $featured ? 'btn-primary' : 'btn-ink' }}" href="{{ route('checkout.show', ['package' => $package] + $query) }}" data-package="{{ $package->slug }}">Start now <x-icon name="arrow-right" class="icon-arrow" /></a>
            @unless ($compact)
                <button type="button" class="btn btn-sm btn-link fw-bold {{ $featured ? 'text-white' : '' }}" data-bs-toggle="modal" data-bs-target="#leadModal" data-lead-type="package" data-package="{{ $package->slug }}" data-title="Ask about {{ $package->category?->name }} — {{ $package->name }}">Ask a question</button>
            @endunless
        @endif
    </div>
</article>
