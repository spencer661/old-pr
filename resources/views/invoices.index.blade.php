<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoices</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }

        .status-sent {
            color: orange;
            font-weight: bold;
        }

        .status-paid {
            color: green;
            font-weight: bold;
        }

        .btn {
            padding: 6px 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-paid {
            background: green;
            color: white;
        }

        .btn-create {
            background: blue;
            color: white;
            margin-bottom: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>

<h2>Invoices</h2>

<a href="{{ route('invoices.create') }}" class="btn btn-create">
    + Create Invoice
</a>

@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

<table>
    <thead>
        <tr>
            <th>Invoice #</th>
            <th>Customer</th>
            <th>Billing Month</th>
            <th>Amount</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->customer->name ?? 'N/A' }}</td>
                <td>{{ $invoice->billing_month }}</td>
                <td>${{ number_format($invoice->amount, 2) }}</td>
                <td>{{ $invoice->due_date }}</td>
                <td class="status-{{ $invoice->status }}">
                    {{ ucfirst($invoice->status) }}
                </td>
                <td>
                    @if($invoice->status !== 'paid')
                        <form method="POST" action="{{ route('invoices.paid', $invoice->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-paid">
                                Mark Paid
                            </button>
                        </form>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No invoices found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
