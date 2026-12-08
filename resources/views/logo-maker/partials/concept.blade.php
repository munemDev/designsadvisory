<article class="concept" data-key="{{ $c['key'] }}">
    <div class="concept__art" style="background:{{ $c['config']['bg'] }}">{!! $c['svg'] !!}</div>
    <div class="concept__bar">
        <form method="POST" action="{{ route('logo-maker.designs.store') }}" class="d-flex flex-grow-1" data-save-form>
            @csrf
            <input type="hidden" name="config" value="{{ json_encode($c['config']) }}">
            <button class="btn btn-dark btn-sm w-100" type="submit"><x-icon name="pen" /> Customise</button>
        </form>
        <button type="button" class="fav-btn" aria-pressed="{{ ! empty($c['favorite']) ? 'true' : 'false' }}" data-fav data-key="{{ $c['key'] }}" aria-label="Save {{ $c['meta']['layout'] ?? '' }} concept to favourites"><x-icon name="heart" /></button>
    </div>
    <script type="application/json" data-config>{!! json_encode($c['config'], JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
</article>
