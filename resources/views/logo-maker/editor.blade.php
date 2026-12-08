@extends('layouts.app')
@section('no_footer', true)
@section('body_class', 'is-editor')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush

@php
    $range = function (string $bind, string $label, $min, $max, $step = 1) {
        $id = 'ed-'.str_replace('.', '-', $bind);
        return '<div class="mb-3"><label class="form-label" for="'.$id.'">'.e($label).'</label><div class="range-row"><input type="range" class="form-range" id="'.$id.'" min="'.$min.'" max="'.$max.'" step="'.$step.'" data-bind="'.$bind.'" data-type="number"><output for="'.$id.'" data-out="'.$bind.'"></output></div></div>';
    };
    $color = function (string $bind, string $label) {
        $id = 'ed-'.str_replace('.', '-', $bind);
        return '<div class="d-flex align-items-center justify-content-between gap-2 mb-2"><label class="small fw-bold" for="'.$id.'">'.e($label).'</label><input type="color" class="form-control form-control-color" id="'.$id.'" data-bind="'.$bind.'"></div>';
    };
    $seg = function (string $bind, string $label, array $opts) {
        $h = '<div class="mb-3"><span class="form-label d-block" id="lbl-'.str_replace('.', '-', $bind).'">'.e($label).'</span><div class="seg" role="group" aria-labelledby="lbl-'.str_replace('.', '-', $bind).'">';
        foreach ($opts as $v => $l) { $h .= '<button type="button" data-seg="'.$bind.'" data-value="'.$v.'" aria-pressed="false">'.e($l).'</button>'; }
        return $h.'</div></div>';
    };
@endphp

@section('content')
<div class="editor" data-module="maker-editor"
     data-update-url="{{ route('logo-maker.designs.update', $design) }}"
     data-can-edit="{{ $canEdit ? '1' : '0' }}">
    <script type="application/json" data-engine>{!! json_encode($engine, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/json" data-design>{!! json_encode($design->config, JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>

    <div class="editor__top">
        <div class="title"><a class="btn btn-sm btn-outline-ink" href="{{ route('logo-maker.concepts') }}" aria-label="Back to concepts"><x-icon name="arrow-left" /></a> <span class="text-truncate">{{ $design->business_name }}</span> <small class="d-none d-md-inline">Logo editor</small></div>
        <div class="btn-group" role="group" aria-label="History">
            <button class="btn btn-sm btn-outline-ink" type="button" data-action="undo" disabled aria-label="Undo (Ctrl+Z)" title="Undo (Ctrl+Z)"><x-icon name="undo" /></button>
            <button class="btn btn-sm btn-outline-ink" type="button" data-action="redo" disabled aria-label="Redo (Ctrl+Shift+Z)" title="Redo (Ctrl+Shift+Z)"><x-icon name="redo" /></button>
            <button class="btn btn-sm btn-outline-ink" type="button" data-action="reset" aria-label="Reset to the saved version" title="Reset"><x-icon name="reset" /></button>
        </div>
        <span class="save-state" data-save-state data-state="saved" role="status" aria-live="polite">{{ $canEdit ? 'All changes saved' : 'View only — this design has been purchased' }}</span>
        <div class="d-none d-lg-flex gap-2">
            <a class="btn btn-sm btn-outline-ink" href="{{ route('logo-maker.mockups', $design) }}" data-nav-save>Preview mockups</a>
            <a class="btn btn-sm btn-primary" href="{{ route('logo-maker.packages', $design) }}" data-nav-save>Continue <x-icon name="arrow-right" /></a>
        </div>
    </div>

    <div class="editor__main">
        <div class="editor__rail" role="tablist" aria-label="Editor tools" aria-orientation="vertical">
            @foreach (['text' => ['type', 'Text'], 'symbol' => ['shapes', 'Icon'], 'colors' => ['palette', 'Colours'], 'layout' => ['layout', 'Layout']] as $key => [$icon, $label])
                <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-tab="{{ $key }}"><x-icon :name="$icon" />{{ $label }}</button>
            @endforeach
        </div>

        <div class="editor__panel">
            <section role="tabpanel" id="panel-text" aria-labelledby="tab-text" data-panel="text">
                <h2>Text</h2>
                <div class="mb-3"><label class="form-label" for="ed-name-text">Business name</label><input class="form-control" id="ed-name-text" maxlength="60" data-bind="name.text"></div>
                <div class="mb-3"><label class="form-label" for="ed-slogan-text">Slogan</label><input class="form-control" id="ed-slogan-text" maxlength="80" data-bind="slogan.text" placeholder="Optional"></div>
                <div class="seg mb-3" role="group" aria-label="Which text to style">
                    <button type="button" data-target-text="name" aria-pressed="true">Name</button>
                    <button type="button" data-target-text="slogan" aria-pressed="false">Slogan</button>
                </div>
                @foreach (['name' => [12, 160], 'slogan' => [8, 80]] as $t => [$min, $max])
                    <div data-text-group="{{ $t }}" @if($t === 'slogan') hidden @endif>
                        {!! $range($t.'.size', 'Size', $min, $max) !!}
                        {!! $range($t.'.tracking', 'Letter spacing', -100, 800, 10) !!}
                        {!! $seg($t.'.case', 'Case', ['none' => 'As typed', 'upper' => 'AA', 'lower' => 'aa', 'title' => 'Aa']) !!}
                        <span class="form-label d-block">Font</span>
                        <div class="font-list" data-font-list="{{ $t }}.font" role="group" aria-label="{{ ucfirst($t) }} font"></div>
                    </div>
                @endforeach
            </section>

            <section role="tabpanel" id="panel-symbol" aria-labelledby="tab-symbol" data-panel="symbol" hidden>
                <h2>Icon</h2>
                <div class="mb-3"><label class="form-label" for="ed-symbol-search">Search icons</label><input type="search" class="form-control" id="ed-symbol-search" placeholder="e.g. leaf, house, star" data-symbol-search></div>
                <div class="symbol-grid mb-4" data-symbol-grid role="group" aria-label="Icons"></div>
                {!! $range('symbol.scale', 'Icon size', 0.3, 2.5, 0.05) !!}
                {!! $range('symbol.dx', 'Nudge horizontally', -150, 150) !!}
                {!! $range('symbol.dy', 'Nudge vertically', -150, 150) !!}
                <div data-mono-group hidden>
                    <div class="mb-3"><label class="form-label" for="ed-mono">Monogram letters</label><input class="form-control" id="ed-mono" maxlength="3" data-bind="symbol.mono.text"></div>
                    {!! $range('symbol.mono.size', 'Letter size', 0.15, 0.8, 0.01) !!}
                </div>
                <button type="button" class="btn btn-sm btn-outline-ink" data-action="remove-symbol">Remove icon (text only)</button>
            </section>

            <section role="tabpanel" id="panel-colors" aria-labelledby="tab-colors" data-panel="colors" hidden>
                <h2>Colours</h2>
                <span class="form-label d-block">Palettes</span>
                <div class="d-grid gap-2 mb-4" data-palettes></div>
                {!! $color('bg', 'Background') !!}
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="ed-transparent" data-bind="transparent" data-type="bool"><label class="form-check-label" for="ed-transparent">Transparent background</label></div>
                {!! $color('name.color', 'Name') !!}
                {!! $color('slogan.color', 'Slogan') !!}
                {!! $color('symbol.color', 'Icon — main') !!}
                {!! $color('symbol.color2', 'Icon — accent') !!}
                {!! $color('symbol.mono.color', 'Monogram') !!}
                {!! $color('badge.color', 'Badge') !!}
            </section>

            <section role="tabpanel" id="panel-layout" aria-labelledby="tab-layout" data-panel="layout" hidden>
                <h2>Layout</h2>
                {!! $seg('layout', 'Arrangement', ['stacked' => 'Stacked', 'inline' => 'Inline', 'badge' => 'Badge', 'wordmark' => 'Text']) !!}
                {!! $seg('align', 'Alignment', ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right']) !!}
                {!! $range('gap', 'Spacing between icon and text', 0, 120) !!}
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="ed-accent" data-bind="accent" data-type="bool"><label class="form-check-label" for="ed-accent">Accent bar (text-only layout)</label></div>
                <span class="form-label d-block">Badge shape</span>
                <div class="symbol-grid" data-badge-grid role="group" aria-label="Badge shape"></div>
            </section>
        </div>

        <div class="editor__stage">
            <div class="editor__canvas" data-canvas aria-label="Logo preview" role="img">{!! $svg !!}</div>
            <div class="editor__zoom" role="group" aria-label="Zoom">
                <button type="button" data-zoom="-1" aria-label="Zoom out"><x-icon name="zoom-out" /></button>
                <span data-zoom-label>100%</span>
                <button type="button" data-zoom="1" aria-label="Zoom in"><x-icon name="zoom-in" /></button>
                <button type="button" data-zoom="0" aria-label="Reset zoom"><x-icon name="reset" /></button>
            </div>
        </div>

        <aside class="editor__side" aria-label="Live previews">
            <div><span class="form-label d-block small fw-bold">On light</span><div class="editor__mini" data-mini="light"></div></div>
            <div><span class="form-label d-block small fw-bold">On dark</span><div class="editor__mini editor__mini--dark" data-mini="dark"></div></div>
            <a class="btn btn-outline-ink" href="{{ route('logo-maker.mockups', $design) }}" data-nav-save>See it on mockups</a>
            <a class="btn btn-primary" href="{{ route('logo-maker.packages', $design) }}" data-nav-save>Continue to packages</a>
            <p class="small text-muted mb-0">Changes save automatically. Final files are available after purchase.</p>
        </aside>
    </div>

    <div class="editor__mobile-save">
        <a class="btn btn-outline-ink" href="{{ route('logo-maker.mockups', $design) }}" data-nav-save>Preview</a>
        <a class="btn btn-primary" href="{{ route('logo-maker.packages', $design) }}" data-nav-save>Continue</a>
    </div>
</div>
@endsection
