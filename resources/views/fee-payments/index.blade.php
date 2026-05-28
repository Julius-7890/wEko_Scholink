@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Finance</h3><div class="pull-right"><a href="{{ route('fee-payments.create') }}" class="btn btn-success">Record Payment</a></div></div>
    <div class="panel-body">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <table class="table table-bordered table-striped">
            <thead><tr><th>Date</th><th>Student</th><th>Category</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($feePayments as $feePayment)
                    <tr>
                        <td>{{ $feePayment->payment_date }}</td>
                        <td>{{ optional($feePayment->student)->first_name }} {{ optional($feePayment->student)->last_name }}</td>
                        <td>{{ $feePayment->category }}</td>
                        <td>{{ number_format($feePayment->amount, 2) }}</td>
                        <td>{{ $feePayment->status }}</td>
                        <td>
                            <a href="{{ route('fee-payments.show', $feePayment) }}" class="btn btn-info btn-xs">View</a>
                            <a href="{{ route('fee-payments.edit', $feePayment) }}" class="btn btn-warning btn-xs">Edit</a>
                            <form action="{{ route('fee-payments.destroy', $feePayment) }}" method="POST" style="display:inline-block;">@csrf @method('DELETE')<button class="btn btn-danger btn-xs">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection
