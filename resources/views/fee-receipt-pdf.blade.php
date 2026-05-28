<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Fee Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 20px;
        }

        .school-name {
            font-size: 24px;
            font-weight: bold;
        }

        .receipt-info {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }

        .label {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
            font-size: 12px;
        }

        .amount {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="school-name">{{ $school->name }}</div>
        <div>{{ $school->address }}</div>
        <div>{{ $school->phone }} | {{ $school->email }}</div>
    </div>

    <h2>Fee Payment Receipt</h2>

    <div class="receipt-info">
        <div>
            <div class="label">Receipt #:</div>
            <div>{{ $feePayment->id }}</div>
        </div>
        <div>
            <div class="label">Date:</div>
            <div>{{ $generatedAt->format('d/m/Y') }}</div>
        </div>
    </div>

    <div class="receipt-info">
        <div>
            <div class="label">Student Name:</div>
            <div>{{ $student->first_name }} {{ $student->last_name }}</div>
            <div class="label">Student ID:</div>
            <div>{{ $student->student_id }}</div>
        </div>
        <div>
            <div class="label">Class:</div>
            <div>{{ $student->schoolClass?->name }} {{ $student->schoolClass?->section }}</div>
        </div>
    </div>

    <table>
        <tr>
            <th>Description</th>
            <th class="amount">Amount</th>
        </tr>
        <tr>
            <td>{{ $feePayment->category }}</td>
            <td class="amount">LRD {{ number_format($feePayment->amount, 2) }}</td>
        </tr>
        <tr class="total">
            <td>Total Amount</td>
            <td class="amount">LRD {{ number_format($feePayment->amount, 2) }}</td>
        </tr>
    </table>

    <div class="receipt-info">
        <div>
            <div class="label">Payment Method:</div>
            <div>{{ $feePayment->payment_method }}</div>
        </div>
        <div>
            <div class="label">Status:</div>
            <div>{{ $feePayment->status }}</div>
        </div>
    </div>

    @if($feePayment->reference)
    <div class="receipt-info">
        <div class="label">Transaction Reference:</div>
        <div>{{ $feePayment->reference }}</div>
    </div>
    @endif

    <div class="footer">
        <p>This is an official receipt from {{ $school->name }}</p>
        <p>Generated on {{ $generatedAt->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>