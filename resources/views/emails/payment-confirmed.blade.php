<x-mail::message>
# Payment received — thank you

We have confirmed your payment of **{{ $order->total() }}** for order **{{ $order->reference }}**.

@if ($order->design)
Your logo files are now unlocked and can be downloaded from your order page.
@else
Our team will be in touch shortly to get your project started.
@endif

<x-mail::button :url="$url">View your order</x-mail::button>

{{ config('brand.name') }}
</x-mail::message>
