@php($stages = ['Business', 'Preferences', 'Concepts', 'Customise', 'Preview', 'Package'])
<div class="wizard__top">
    <div class="container-wide wizard__top-inner">
        @isset($back)<a class="btn btn-sm btn-outline-ink" href="{{ $back }}"><x-icon name="arrow-left" /> Back</a>@endisset
        <div class="wizard__progress">
            <ol class="wizard__steps" aria-label="Logo maker progress">
                @foreach ($stages as $i => $s)
                    <li class="{{ $i + 1 < $current ? 'is-done' : ($i + 1 === $current ? 'is-current' : '') }}" @if($i + 1 === $current) aria-current="step" @endif><span class="visually-hidden">{{ $s }}{{ $i + 1 < $current ? ' (done)' : '' }}</span></li>
                @endforeach
            </ol>
            <div class="wizard__label"><span>Step {{ $current }} of {{ count($stages) }} · {{ $stages[$current - 1] }}</span><span class="d-none d-sm-inline">{{ $stages[$current] ?? 'Done' }} next</span></div>
        </div>
    </div>
</div>
