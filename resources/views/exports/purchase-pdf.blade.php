<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Report PDF</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>
    <h2>Purchase Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Course</th>
           
                <th>Amount</th>
                <th>Paid Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->sl_no }}</td>
                    <td>{{ $purchase->customer->first_name ?? 'N/A' }}</td>
                    <td>{{ $purchase->course->course_name ?? 'N/A' }}</td>
                 
                    <td>{{ $purchase->payment->amount ?? '0.00' }}</td>
                    <td>
    {{ $purchase->payment?->paymentdate
        ? \Carbon\Carbon::parse($purchase->payment->paymentdate)->format('d-m-Y')
        : 'N/A' }}
</td>

                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
