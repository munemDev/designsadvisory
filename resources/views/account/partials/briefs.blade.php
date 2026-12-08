@if ($briefs->isEmpty())
    <div class="empty-state">No briefs yet. <a href="{{ route('brief.landing') }}">Start one</a>.</div>
@else
<div class="table-responsive"><table class="table table-clean align-middle">
    <thead><tr><th scope="col">Business</th><th scope="col">Updated</th><th scope="col">Status</th><th></th></tr></thead>
    <tbody>
        @foreach ($briefs as $b)
            <tr><td class="fw-bold">{{ $b->business_name ?: 'Untitled' }}</td><td>{{ $b->updated_at->diffForHumans() }}</td><td>{{ ucfirst(str_replace('_', ' ', $b->status)) }}</td>
                <td class="text-end">@if ($b->isEditable())<a href="{{ route('brief.step', [$b, $b->current_step]) }}">Continue</a>@else<a href="{{ route('brief.thanks', $b) }}">View</a>@endif</td></tr>
        @endforeach
    </tbody>
</table></div>
@endif
