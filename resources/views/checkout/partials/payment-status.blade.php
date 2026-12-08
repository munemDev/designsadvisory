@php($ps = $order->payment_status)
<p class="status status--{{ $ps === 'paid' ? 'paid' : ($ps === 'failed' ? 'failed' : 'pending') }}" role="status">
    @switch($ps)
        @case('paid') Payment confirmed @break
        @case('failed') Payment not completed @break
        @case('refunded') Refunded @break
        @default Awaiting payment
    @endswitch
</p>
@if (! in_array($ps, ['paid', 'refunded']))
    <p class="small text-muted">Work starts once payment is confirmed. If you haven't paid online, our team will email you a secure payment link.</p>
@endif
