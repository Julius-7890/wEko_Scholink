<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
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
            font-size: 20px;
            font-weight: bold;
        }

        .employee-info {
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

        .amount {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="school-name">{{ $school->name }}</div>
        <div>Salary Payslip</div>
    </div>

    <div class="employee-info">
        <div>
            <div class="label">Employee:</div>
            <div>{{ $staff->name }}</div>
            <div class="label">Position:</div>
            <div>{{ $staff->role_title }}</div>
            <div class="label">Department:</div>
            <div>{{ $staff->department }}</div>
        </div>
        <div>
            <div class="label">Payslip Period:</div>
            <div>{{ \Carbon\Carbon::create($payslip->year, $payslip->month, 1)->format('F Y') }}</div>
            <div class="label">Status:</div>
            <div>{{ ucfirst($payslip->status) }}</div>
        </div>
    </div>

    <table>
        <tr>
            <th>Description</th>
            <th class="amount">Amount (LRD)</th>
        </tr>
        <tr>
            <td>Base Salary</td>
            <td class="amount">{{ number_format($payslip->base_salary, 2) }}</td>
        </tr>

        @foreach($allowances as $allowance)
        <tr>
            <td>&nbsp;&nbsp;+ {{ $allowance->name }}</td>
            <td class="amount">{{ number_format($allowance->amount, 2) }}</td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td>Gross Salary</td>
            <td class="amount">{{ number_format($payslip->gross_salary, 2) }}</td>
        </tr>

        @foreach($deductions as $deduction)
        <tr>
            <td>&nbsp;&nbsp;- {{ $deduction->name }}</td>
            <td class="amount">{{ number_format($deduction->getAmountForSalary($payslip->base_salary), 2) }}</td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td>Total Deductions</td>
            <td class="amount">{{ number_format($payslip->total_deductions, 2) }}</td>
        </tr>

        <tr class="total-row" style="background-color: #e8f4f8; font-size: 16px;">
            <td>NET SALARY</td>
            <td class="amount">{{ number_format($payslip->net_salary, 2) }}</td>
        </tr>
    </table>

    @if($payslip->payment_date)
    <div class="employee-info">
        <div>
            <div class="label">Payment Method:</div>
            <div>{{ ucfirst($payslip->payment_method ?? 'Not specified') }}</div>
        </div>
        <div>
            <div class="label">Payment Date:</div>
            <div>{{ $payslip->payment_date->format('d/m/Y') }}</div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>This is an official payslip from {{ $school->name }}</p>
        <p>Generated on {{ $generatedAt->format('d/m/Y H:i') }}</p>
        <p>Please keep this document for your records</p>
    </div>
</body>

</html>