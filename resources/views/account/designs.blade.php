@extends('account.layout')
@section('account')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Saved designs</h1><a class="btn btn-primary" href="{{ route('logo-maker.start') }}">New design</a></div>
@include('account.partials.designs', ['designs' => $designs])
<div class="mt-4">{{ $designs->links() }}</div>
@endsection
