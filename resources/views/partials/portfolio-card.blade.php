<article class="p-card" data-category="{{ $item->category?->slug }}">
    @if ($item->is_placeholder)<span class="badge-sample" title="Generated sample — development placeholder">Sample concept</span>@endif
    <button type="button" class="p-card__media" data-lightbox data-type="{{ $item->media_type === 'video' ? ($item->video_url && str_contains($item->video_url, 'youtu') ? 'youtube' : 'video') : 'image' }}"
        data-src="{{ $item->media_type === 'video' ? (preg_match('~(?:youtu\.be/|v=|embed/)([\w-]{11})~', (string) $item->video_url, $m) ? $m[1] : $item->video_url) : $item->imageUrl() }}"
        data-title="{{ $item->title }}" data-href="{{ route('portfolio.show', $item) }}" aria-label="Preview {{ $item->title }}">
        <img src="{{ $item->imageUrl() }}" alt="{{ $item->alt ?: $item->title }}" loading="lazy" decoding="async" width="800" height="600">
    </button>
    <div class="p-card__body">
        <a href="{{ route('portfolio.show', $item) }}">{{ $item->title }}</a>
        <small>{{ $item->category?->name }}</small>
    </div>
</article>
