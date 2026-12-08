@extends('layouts.app')
@section('content')
<section class="section pt-4"><div class="container-wide">
    <h1 class="h2">Designer workspace</h1>
    <p class="text-muted">Orders assigned to you. Payments and payouts are handled outside this system.</p>
    @if ($orders->isEmpty())<div class="empty-state">No orders are assigned to you yet.</div>@else
    <div class="table-responsive"><table class="table table-clean align-middle">
        <thead><tr><th scope="col">Order</th><th scope="col">Package</th><th scope="col">Status</th><th scope="col">Placed</th><th></th></tr></thead>
        <tbody>@foreach ($orders as $o)<tr><td class="fw-bold">{{ $o->reference }}</td><td>{{ $o->packageItem()?->name }}</td><td>{{ ucfirst(str_replace('_', ' ', $o->status)) }}</td><td>{{ $o->created_at->format('j M Y') }}</td><td class="text-end"><a href="{{ route('designer.orders.show', $o) }}">Open</a></td></tr>@endforeach</tbody>
    </table></div>{{ $orders->links() }}@endif
</div></section>
@endsection
