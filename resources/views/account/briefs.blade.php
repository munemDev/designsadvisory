@extends('account.layout')
@section('account')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Briefs</h1><a class="btn btn-primary" href="{{ route('brief.landing') }}">New brief</a></div>
@include('account.partials.briefs', ['briefs' => $briefs])
<div class="mt-4">{{ $briefs->links() }}</div>
@endsection
