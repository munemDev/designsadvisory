@extends('account.layout')
@section('account')
<a class="small fw-bold" href="{{ route('account.orders') }}">← All orders</a>
<h1 class="h2 mt-2 mb-1">Order {{ $order->reference }}</h1>
<p class="text-muted">Placed {{ $order->created_at->format('j F Y, H:i') }} · {{ ucfirst(str_replace('_', ' ', $order->status)) }}</p>
@include('checkout.partials.payment-status', ['order' => $order])
<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="panel">
            <h2 class="h5">Items</h2>
            <table class="table-clean w-100"><tbody>
                @foreach ($order->items as $i)<tr><td>{{ $i->name }}</td><td class="text-end">{{ \App\Support\Money::format($i->line_total_cents, $order->currency) }}</td></tr>@endforeach
                @if ($order->tax_cents)<tr><td>Tax</td><td class="text-end">{{ \App\Support\Money::format($order->tax_cents, $order->currency) }}</td></tr>@endif
                <tr class="fw-bold"><td>Total</td><td class="text-end">{{ $order->total() }}</td></tr>
            </tbody></table>
            @php($snap = $order->packageItem()?->snapshot ?? [])
            @if (! empty($snap['features']))<h3 class="h6 mt-4">Included</h3><ul class="check-list small">@foreach ($snap['features'] as $f)<li><x-icon name="check" /> {{ $f }}</li>@endforeach</ul>@endif
        </div>
    </div>
    <div class="col-lg-5 d-grid gap-3 align-content-start">
        <div class="panel">
            <h2 class="h5">Files</h2>
            @if (! $order->isPaid())
                <p class="small text-muted mb-0">Files become available here once payment is confirmed.</p>
            @else
                @if ($order->design)<a class="btn btn-dark w-100 mb-2" href="{{ route('logo-maker.packages', $order->design) }}"><x-icon name="download" /> Logo maker files</a>@endif
                @forelse ($order->assets as $a)
                    <a class="d-flex justify-content-between align-items-center py-2 border-bottom" href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('account.downloads.show', now()->addMinutes(30), ['asset' => $a]) }}"><span><x-icon name="download" /> {{ $a->label }}</span><small class="text-muted">{{ number_format($a->size / 1048576, 1) }} MB</small></a>
                @empty
                    @unless ($order->design)<p class="small text-muted mb-0">Your designer will upload files here.</p>@endunless
                @endforelse
            @endif
        </div>
        @if ($order->brief)<div class="panel"><h2 class="h5">Brief</h2><p class="small mb-0">{{ $order->brief->business_name ?: 'Untitled' }} — {{ ucfirst(str_replace('_', ' ', $order->brief->status)) }}</p></div>@endif
        <div class="panel"><h2 class="h5">Need help?</h2><a class="btn btn-sm btn-outline-ink" href="{{ route('account.support') }}?order={{ $order->id }}">Contact support</a></div>
    </div>
</div>
@endsection
