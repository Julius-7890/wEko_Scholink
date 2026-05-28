<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - {{ $feePayment->reference ?: $feePayment->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 32px; }
        .receipt { max-width: 760px; margin: 0 auto; border: 1px solid #d1d5db; padding: 28px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #111827; padding-bottom: 16px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 56px; height: 56px; object-fit: contain; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 12px 0; text-align: left; }
        .total { font-size: 24px; font-weight: 800; }
        .actions { max-width: 760px; margin: 0 auto 16px; }
        .actions button { background: #ea580c; color: #fff; border: 0; padding: 10px 16px; border-radius: 4px; font-weight: 700; cursor: pointer; }
        @media print {
            .actions { display: none; }
            body { margin: 18px; }
            .receipt { border: 0; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Print / Save to PDF</button>
    </div>

    <div class="receipt">
        <div class="header">
            <div class="brand">
                <img src="{{ optional($feePayment->student?->school)->logo ? asset('storage/'.$feePayment->student->school->logo) : asset('assets/img/weko-scholink-logo.png') }}" alt="School logo">
                <div>
                    <h1>{{ optional($feePayment->student?->school)->name ?: 'School' }}</h1>
                    <p>wEkO_Scholink Payment Receipt</p>
                </div>
            </div>
            <div>
                <strong>Receipt #</strong><br>
                {{ $feePayment->reference ?: str_pad((string) $feePayment->id, 6, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <table>
            <tr><th>Student</th><td>{{ optional($feePayment->student)->first_name }} {{ optional($feePayment->student)->last_name }}</td></tr>
            <tr><th>Student ID</th><td>{{ optional($feePayment->student)->student_id }}</td></tr>
            <tr><th>Payment Date</th><td>{{ $feePayment->payment_date }}</td></tr>
            <tr><th>Category</th><td>{{ $feePayment->category }}</td></tr>
            <tr><th>Status</th><td>{{ $feePayment->status }}</td></tr>
            <tr><th>Payment Method</th><td>{{ $feePayment->payment_method }}</td></tr>
            <tr><th>Payer</th><td>{{ $feePayment->payer_name }} {{ $feePayment->payer_phone ? '('.$feePayment->payer_phone.')' : '' }}</td></tr>
            <tr><th>Supported Local Channels</th><td>Orange Money, MTN Mobile Money, Bank Transfer, Cash, Cheque</td></tr>
            <tr><th>Notes</th><td>{{ $feePayment->notes }}</td></tr>
            <tr><th>Amount</th><td class="total">{{ number_format($feePayment->amount, 2) }}</td></tr>
        </table>
    </div>
</body>
</html>
