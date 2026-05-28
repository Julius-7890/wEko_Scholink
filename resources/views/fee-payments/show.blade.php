@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Payment Details</h3></div>
    <div class="panel-body">
        <table class="table table-bordered">
            <tr><th>Date</th><td>{{ $feePayment->payment_date }}</td></tr>
            <tr><th>Student</th><td>{{ optional($feePayment->student)->first_name }} {{ optional($feePayment->student)->last_name }}</td></tr>
            <tr><th>Category</th><td>{{ $feePayment->category }}</td></tr>
            <tr><th>Amount</th><td>{{ number_format($feePayment->amount, 2) }}</td></tr>
            <tr><th>Status</th><td>{{ $feePayment->status }}</td></tr>
            <tr><th>Payment Method</th><td>{{ $feePayment->payment_method }}</td></tr>
            <tr><th>Payer</th><td>{{ $feePayment->payer_name }} {{ $feePayment->payer_phone ? '('.$feePayment->payer_phone.')' : '' }}</td></tr>
            <tr><th>Reference</th><td>{{ $feePayment->reference }}</td></tr>
            <tr><th>Notes</th><td>{{ $feePayment->notes }}</td></tr>
        </table>
        <a href="{{ route('fee-payments.receipt', $feePayment) }}" class="btn btn-primary">Print Receipt / PDF</a>
        <a href="{{ route('fee-payments.edit', $feePayment) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('fee-payments.index') }}" class="btn btn-default">Back</a>
    </div>
</div></div>
@endsection
