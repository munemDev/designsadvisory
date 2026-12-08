<figure class="review">
    @if ($review->is_placeholder)<span class="badge-sample">Placeholder</span>@endif
    @if ($review->rating)
        <div class="stars" role="img" aria-label="{{ $review->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<x-icon name="star" class="{{ $i <= $review->rating ? '' : 'opacity-25' }}" />@endfor</div>
    @endif
    <blockquote>“{{ $review->quote }}”</blockquote>
    <figcaption>
        <span class="review__avatar" aria-hidden="true">{{ mb_substr($review->author_name, 0, 1) }}</span>
        <span><strong class="d-block">{{ $review->author_name }}</strong>{{ collect([$review->author_title, $review->company])->filter()->implode(', ') }}@if($review->source) · via {{ $review->source }}@endif</span>
    </figcaption>
</figure>
