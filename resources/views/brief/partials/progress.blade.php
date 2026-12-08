<div class="wizard__top">
    <div class="container-wide wizard__top-inner">
        <a class="fw-bold text-decoration-none" href="{{ route('brief.landing') }}"><x-icon name="arrow-left" /> Custom logo brief</a>
        <div class="wizard__progress">
            <ol class="wizard__steps" aria-label="Brief progress">
                @foreach ($steps as $s)
                    <li class="{{ $s->number < $current ? 'is-done' : ($s->number === $current ? 'is-current' : '') }}" @if($s->number === $current) aria-current="step" @endif><span class="visually-hidden">{{ $s->title }}</span></li>
                @endforeach
                <li class="{{ $current > $steps->max('number') ? 'is-current' : '' }}"><span class="visually-hidden">Review</span></li>
            </ol>
            <div class="wizard__label"><span>{{ $current > $steps->max('number') ? 'Review' : 'Step '.$steps->search(fn ($s) => $s->number === $current) + 1 .' of '.$steps->count() }}</span>
                @if ($brief->isEditable())<a class="text-muted" href="{{ route('brief.skip', $brief) }}">Skip the brief</a>@endif</div>
        </div>
    </div>
</div>
