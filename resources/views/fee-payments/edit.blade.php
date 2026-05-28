@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Edit Payment</h3></div>
    <div class="panel-body">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('fee-payments.update', $feePayment) }}" method="POST">
            @csrf @method('PUT')
            @include('fee-payments.partials.form')
            <button class="btn btn-success" type="submit">Update Payment</button>
            <a href="{{ route('fee-payments.index') }}" class="btn btn-default">Cancel</a>
        </form>
    </div>
</div></div>
@endsection
