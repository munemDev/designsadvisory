<x-mail::message>
# Thanks, {{ $order->customer_name }}

We have received your order **{{ $order->reference }}**.

<x-mail::table>
| Item | Price |
|:-----|------:|
@foreach ($order->items as $item)
| {{ $item->name }} | {{ \App\Support\Money::format($item->line_total_cents, $order->currency) }} |
@endforeach
@if ($order->tax_cents)
| Tax | {{ \App\Support\Money::format($order->tax_cents, $order->currency) }} |
@endif
| **Total** | **{{ $order->total() }}** |
</x-mail::table>

@if ($order->isPaid())
Your payment has been confirmed and our team will start shortly.
@else
**Payment status: awaiting payment.** Your order is reserved but work starts only once payment is confirmed. Our team will contact you with a secure payment link if you have not already paid online.
@endif

<x-mail::button :url="$url">View your order</x-mail::button>

Questions? Just reply to this email.

{{ config('brand.name') }}
</x-mail::message>
