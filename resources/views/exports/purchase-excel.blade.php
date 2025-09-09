<h3>Purchase Report</h3>

<table>
    <thead>
        <tr>
            <th>SL.No</th>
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
