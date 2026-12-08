@props(['sub' => null, 'tag' => 'h2', 'id' => null])
<div {{ $attributes->merge(['class' => 'sec-title']) }}>
    <span class="sec-bar" aria-hidden="true"></span>
    <{{ $tag }} @if($id) id="{{ $id }}" @endif>{{ $slot }}</{{ $tag }}>
    @if ($sub)<p class="sec-title__sub">{{ $sub }}</p>@endif
</div>
