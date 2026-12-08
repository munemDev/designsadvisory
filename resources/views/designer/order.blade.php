@extends('layouts.app')
@section('content')
<section class="section pt-4"><div class="container-wide">
    <a class="small fw-bold" href="{{ route('designer.dashboard') }}">← Assigned orders</a>
    <h1 class="h2 mt-2">Order {{ $order->reference }}</h1>
    <p class="text-muted">{{ $order->packageItem()?->name }} · {{ ucfirst(str_replace('_', ' ', $order->status)) }}</p>
    <div class="row g-4">
        <div class="col-lg-7"><div class="panel">
            <h2 class="h5">Brief</h2>
            @if ($order->brief)
                <dl class="row small mb-0">@foreach ($order->brief->answers as $a)@continue(in_array($a->field, ['email', 'phone', 'sms_consent', 'email_consent']))<dt class="col-sm-4 text-muted">{{ str_replace('_', ' ', ucfirst($a->field)) }}</dt><dd class="col-sm-8">{{ is_array($a->value) ? implode(', ', $a->value) : (is_bool($a->value) ? ($a->value ? 'Yes' : 'No') : $a->value) }}</dd>@endforeach</dl>
            @else<p class="small text-muted mb-0">No brief attached.</p>@endif
        </div></div>
        <div class="col-lg-5"><div class="panel">
            <h2 class="h5">Included</h2>
            <ul class="check-list small">@foreach ($order->packageItem()?->snapshot['features'] ?? [] as $f)<li><x-icon name="check" /> {{ $f }}</li>@endforeach</ul>
            @if ($order->design)<h3 class="h6">Customer's logo-maker design</h3><img class="w-100 border rounded" src="{{ route('logo-maker.designs.preview', $order->design) }}" alt="Design preview">@endif
        </div></div>
    </div>
</div></section>
@endsection
