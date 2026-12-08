@extends('layouts.app')
@push('head')<link rel="stylesheet" href="{{ route('logo-maker.fonts') }}">@endpush
@section('content')
<section class="section pt-4 checkout">
    <div class="container-wide">
        <p class="eyebrow mb-1">Secure checkout</p>
        <h1 class="h2 mb-4">Complete your order</h1>
        <form method="POST" action="{{ route('checkout.store', $package) }}" class="row g-4 align-items-start" data-module="checkout" data-once novalidate
              data-base="{{ $package->price_cents }}" data-tax-bps="{{ $quote['tax_rate_bps'] }}" data-currency="{{ $quote['currency'] }}">
            @csrf
            <x-form.spam-guard />
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
            @if ($design)<input type="hidden" name="design" value="{{ $design->uuid }}">@endif
            @if ($brief)<input type="hidden" name="brief" value="{{ $brief->uuid }}">@endif

            <div class="col-lg-7 d-grid gap-4">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert"><strong>Please check the form:</strong> {{ $errors->first() }}</div>
                @endif
                <section class="panel" aria-labelledby="co-details">
                    <h2 class="h5" id="co-details">Your details</h2>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-bold" for="co-name">Full name *</label><input class="form-control @error('name') is-invalid @enderror" id="co-name" name="name" value="{{ old('name', $prefill['name']) }}" required maxlength="120" autocomplete="name">@error('name')<div class="field-error">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label fw-bold" for="co-email">Email *</label><input class="form-control @error('email') is-invalid @enderror" id="co-email" type="email" name="email" value="{{ old('email', $prefill['email']) }}" required maxlength="190" autocomplete="email">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><x-form.country name="country" id="co-country" :value="$prefill['country']" required /></div>
                        <div class="col-md-6"><label class="form-label fw-bold" for="co-phone">Phone</label><input class="form-control @error('phone') is-invalid @enderror" id="co-phone" type="tel" name="phone" value="{{ old('phone', $prefill['phone']) }}" maxlength="32" autocomplete="tel">@error('phone')<div class="field-error">{{ $message }}</div>@enderror</div>
                        <div class="col-12"><label class="form-label fw-bold" for="co-company">Company <span class="fw-normal text-muted">(optional)</span></label><input class="form-control" id="co-company" name="company" value="{{ old('company', $prefill['company']) }}" maxlength="120" autocomplete="organization"></div>
                        <div class="col-12"><label class="form-label fw-bold" for="co-notes">Notes for our team <span class="fw-normal text-muted">(optional)</span></label><textarea class="form-control" id="co-notes" name="notes" rows="3" maxlength="2000">{{ old('notes') }}</textarea></div>
                    </div>
                </section>

                @if ($addons->isNotEmpty())
                <section class="panel" aria-labelledby="co-addons">
                    <h2 class="h5" id="co-addons">Add-ons <span class="fw-normal text-muted small">— optional</span></h2>
                    <div class="d-grid gap-2">
                        @foreach ($addons as $a)
                            <label class="addon">
                                <input class="form-check-input" type="checkbox" name="addons[]" value="{{ $a->slug }}" data-price="{{ $a->price_cents }}" data-name="{{ $a->name }}" @checked(in_array($a->slug, old('addons', [])))>
                                <span><strong class="d-block">{{ $a->name }}</strong><small class="text-muted">{{ $a->description }}</small></span>
                                <span class="addon__price">+{{ \App\Support\Money::format($a->price_cents) }}</span>
                            </label>
                        @endforeach
                    </div>
                </section>
                @endif

                <section class="panel" aria-labelledby="co-pay">
                    <h2 class="h5" id="co-pay">Payment</h2>
                    @if ($gateway->key() === 'stripe')
                        <p class="mb-0">After you place your order you'll be taken to our payment provider's secure page to pay by card. We never see or store your card details.</p>
                    @else
                        <div class="notice" role="note"><strong>Pay after ordering.</strong> Online card payment isn't enabled yet. When you place your order it is saved as <em>awaiting payment</em> and our team emails you a secure payment link. Work starts once payment is confirmed.</div>
                    @endif
                </section>

                <section class="panel">
                    <x-form.consents prefix="co-" />
                    <div class="form-check mt-3">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="co-terms" name="terms" value="1" required>
                        <label class="form-check-label" for="co-terms">I agree to the <a href="{{ route('legal.terms-and-conditions') }}" target="_blank">terms &amp; conditions</a> and <a href="{{ route('legal.refund-policy') }}" target="_blank">refund policy</a>. *</label>
                        @error('terms')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </section>
            </div>

            <aside class="col-lg-5">
                <div class="summary position-sticky" style="top:calc(var(--header-h) + 1rem)" aria-labelledby="co-summary">
                    <h2 class="h5" id="co-summary">Order summary</h2>
                    @if ($design)
                        <div class="concept mb-3"><div class="concept__art" style="background:{{ $design->config['bg'] }}">{!! app(\App\Services\LogoMaker\LogoRenderer::class)->render($design->config) !!}</div></div>
                    @endif
                    @if ($brief)<p class="small text-muted">Linked brief: {{ $brief->business_name ?: 'Untitled' }}</p>@endif
                    <div class="summary__line"><span><strong>{{ $package->category->name }} — {{ $package->name }}</strong>@if($package->delivery_time)<small class="d-block text-muted">Delivery: {{ $package->delivery_time }}</small>@endif</span><span>{{ $package->price() }}</span></div>
                    <div data-addon-lines>
                        @foreach ($quote['addons'] as $a)<div class="summary__line"><span>{{ $a->name }}</span><span>{{ \App\Support\Money::format($a->price_cents) }}</span></div>@endforeach
                    </div>
                    @if ($quote['tax_rate_bps'] > 0)<div class="summary__line"><span>Tax ({{ rtrim(rtrim(number_format($quote['tax_rate_bps'] / 100, 2), '0'), '.') }}%)</span><span data-tax>{{ \App\Support\Money::format($quote['tax'], $quote['currency']) }}</span></div>@endif
                    <div class="summary__total"><span>Total</span><span data-total aria-live="polite">{{ \App\Support\Money::format($quote['total'], $quote['currency']) }}</span></div>
                    <ul class="check-list small my-3">
                        @foreach ($package->features->take(6) as $f)<li><x-icon name="check" /> {{ $f->label }}</li>@endforeach
                    </ul>
                    <button class="btn btn-primary btn-lg w-100" type="submit">{{ $gateway->key() === 'stripe' ? 'Continue to payment' : 'Place order' }}</button>
                    <p class="small text-muted mt-2 mb-0">The final amount is calculated on our server. You will see your order reference on the next page.</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection
