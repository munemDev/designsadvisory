@if ($work->isNotEmpty())
<section class="section section--white" aria-labelledby="work-title">
    <div class="container-wide">
        <div class="section-head section-head--split">
            <div><p class="eyebrow">Recent work</p><h2 id="work-title">{{ $title ?? 'From our portfolio' }}</h2></div>
            <div class="d-flex justify-content-lg-end"><a class="btn btn-outline-ink" href="{{ route('portfolio.index', isset($category) ? ['category' => $category] : []) }}">View portfolio <x-icon name="arrow-right" class="icon-arrow" /></a></div>
        </div>
        <div class="portfolio-grid">
            @foreach ($work as $item)
                @include('partials.portfolio-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>
@endif
