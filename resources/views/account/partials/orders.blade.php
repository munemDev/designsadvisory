@if ($orders->isEmpty())
    <div class="empty-state">No orders yet. <a href="{{ route('pricing') }}">See packages</a>.</div>
@else
<div class="table-responsive"><table class="table table-clean align-middle">
    <thead><tr><th scope="col">Reference</th><th scope="col">Date</th><th scope="col">Total</th><th scope="col">Payment</th><th scope="col">Status</th><th></th></tr></thead>
    <tbody>
        @foreach ($orders as $o)
            <tr>
                <td class="fw-bold">{{ $o->reference }}</td><td>{{ $o->created_at->format('j M Y') }}</td><td>{{ $o->total() }}</td>
                <td><span class="status status--{{ $o->isPaid() ? 'paid' : ($o->payment_status === 'failed' ? 'failed' : 'pending') }}">{{ ucfirst($o->payment_status) }}</span></td>
                <td>{{ ucfirst(str_replace('_', ' ', $o->status)) }}</td>
                <td class="text-end"><a href="{{ route('account.orders.show', $o) }}">View</a></td>
            </tr>
        @endforeach
    </tbody>
</table></div>
@endif
