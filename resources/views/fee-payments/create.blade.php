@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Record Payment</h3></div>
    <div class="panel-body">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('fee-payments.store') }}" method="POST">
            @csrf
            @include('fee-payments.partials.form', ['feePayment' => null])
            <button class="btn btn-success" type="submit">Save Payment</button>
            <a href="{{ route('fee-payments.index') }}" class="btn btn-default">Cancel</a>
        </form>
    </div>
</div></div>
@endsection
