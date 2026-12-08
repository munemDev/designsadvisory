@if ($designs->isEmpty())
    <div class="empty-state">No saved designs yet. <a href="{{ route('logo-maker.start') }}">Create your first logo</a>.</div>
@else
<div class="concept-grid">
    @foreach ($designs as $d)
        <article class="concept">
            <div class="concept__art" style="background:{{ $d->config['bg'] ?? '#fff' }}"><img src="{{ route('logo-maker.designs.preview', $d) }}" alt="{{ $d->business_name }} logo preview" loading="lazy" class="w-100 h-100"></div>
            <div class="concept__bar">
                <a class="btn btn-sm btn-dark" href="{{ route('logo-maker.editor', $d) }}">{{ $d->status === 'purchased' ? 'View' : 'Edit' }}</a>
                <a class="btn btn-sm btn-outline-ink" href="{{ route('logo-maker.packages', $d) }}">{{ $d->status === 'purchased' ? 'Download' : 'Buy' }}</a>
                @if ($d->status !== 'purchased')
                    <form method="POST" action="{{ route('account.designs.destroy', $d) }}" data-confirm="Delete this design?">@csrf @method('DELETE')<button class="fav-btn" type="submit" aria-label="Delete {{ $d->business_name }}"><x-icon name="x" /></button></form>
                @endif
            </div>
        </article>
    @endforeach
</div>
@endif
