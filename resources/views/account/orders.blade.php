@extends('account.layout')
@section('account')
<h1 class="h2 mb-4">Orders</h1>
@include('account.partials.orders', ['orders' => $orders])
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
