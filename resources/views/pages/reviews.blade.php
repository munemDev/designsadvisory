@extends('layouts.app')
@section('content')
<section class="page-hero">
    <div class="container-wide">
        @include('partials.breadcrumbs')
        <p class="eyebrow">Reviews</p>
        <h1>What our clients say.</h1>
        <p class="lead">We only publish feedback from real customers who have given permission.</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container-wide">
        @if ($videos->isNotEmpty())
            <div class="video-grid mb-5">
                @foreach ($videos as $v)
                    @php($yt = $v->youtubeId())
                    <button type="button" class="video-card" data-lightbox data-type="{{ $yt ? 'youtube' : 'video' }}" data-src="{{ $yt ?: $v->video_url }}" data-title="{{ $v->author_name }}">
                        @if ($v->poster_path || $yt)<img src="{{ $v->poster_path ? asset($v->poster_path) : 'https://i.ytimg.com/vi/'.$yt.'/hqdefault.jpg' }}" alt="" loading="lazy">@endif
                        <span class="video-card__play"><x-icon name="play" /></span>
                        <span class="video-card__meta"><strong class="d-block">{{ $v->author_name }}</strong><small>{{ $v->company }}</small></span>
                        <span class="visually-hidden">Play video testimonial</span>
                    </button>
                @endforeach
            </div>
        @endif
        @if ($reviews->isEmpty())
            <div class="empty-state">
                <h2 class="h4">Reviews are on their way</h2>
                <p class="mb-3">We are a new studio and will publish verified reviews here as projects complete. Want to see our work instead?</p>
                <a class="btn btn-outline-ink" href="{{ route('portfolio.index') }}">Browse the portfolio</a>
            </div>
        @else
            <div class="review-wall">@foreach ($reviews as $r)@include('partials.review', ['review' => $r])@endforeach</div>
            {{ $reviews->links() }}
        @endif
    </div>
</section>
@endsection
