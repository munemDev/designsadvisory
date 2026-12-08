@extends('account.layout')
@section('account')
<h1 class="h2 mb-4">Support</h1>
<form class="panel mb-4" method="POST" action="{{ route('account.support.store') }}" data-once novalidate>
    @csrf
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label fw-bold" for="sp-subject">Subject</label><input class="form-control @error('subject') is-invalid @enderror" id="sp-subject" name="subject" value="{{ old('subject') }}" required maxlength="160">@error('subject')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label fw-bold" for="sp-order">Related order</label><select class="form-select" id="sp-order" name="order_id"><option value="">None</option>@foreach ($orders as $o)<option value="{{ $o->id }}" @selected((string) old('order_id', request('order')) === (string) $o->id)>{{ $o->reference }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-label fw-bold" for="sp-msg">Message</label><textarea class="form-control @error('message') is-invalid @enderror" id="sp-msg" name="message" rows="4" required maxlength="5000">{{ old('message') }}</textarea>@error('message')<div class="field-error">{{ $message }}</div>@enderror</div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Send request</button></div>
    </div>
</form>
@forelse ($tickets as $t)
    <article class="panel mb-3">
        <div class="d-flex justify-content-between gap-2"><strong>#{{ $t->id }} · {{ $t->subject }}</strong><span class="status status--{{ $t->status === 'open' ? 'pending' : 'paid' }}">{{ ucfirst($t->status) }}</span></div>
        <p class="small text-muted mb-2">{{ $t->created_at->format('j M Y') }}@if($t->order) · {{ $t->order->reference }}@endif</p>
        <p class="mb-0" style="white-space:pre-line">{{ $t->message }}</p>
        @if ($t->reply)<div class="notice mt-3"><strong>Our reply:</strong><p class="mb-0" style="white-space:pre-line">{{ $t->reply }}</p></div>@endif
    </article>
@empty
    <p class="text-muted">No support requests yet.</p>
@endforelse
{{ $tickets->links() }}
@endsection
