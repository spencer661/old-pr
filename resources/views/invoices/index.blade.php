@extends('layouts.app')

@section('content')
<h2>Invoices</h2>

<table>
    <tr>
        <th>Invoice #</th>
        <th>Customer ID</th>
        <th>Billing Month</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Email</th>
        <th>PDF</th>
    </tr>

    @foreach($invoices as $invoice)
        <tr>
            <td>{{ $invoice->invoice_number }}</td>
            <td>{{ $invoice->customer_id }}</td>
            <td>{{ $invoice->billing_month }}</td>
            <td>${{ number_format($invoice->amount, 2) }}</td>

            <td>
                @if($invoice->status === 'sent')
                    <span style="color: green; font-weight: bold;">Sent</span>
                @elseif($invoice->status === 'paid')
                    <span style="color: blue; font-weight: bold;">Paid</span>
                @elseif($invoice->status === 'overdue')
                    <span style="color: red; font-weight: bold;">Overdue</span>
                @else
                    <span style="color: gray;">{{ ucfirst($invoice->status) }}</span>
                @endif
            </td>

            <td>
                {{-- ✅ Start the flow: Preview -> Confirm -> Send -> Success --}}
                <a href="{{ route('invoices.previewEmail', $invoice) }}">
                    Preview Email
                </a>

            </td>

            <td>
                <a href="{{ route('invoices.pdfPreview', $invoice) }}" target="_blank">
                    Preview PDF
                </a>
            </td>
        </tr>
    @endforeach
</table>

{{-- If you’re paginating, show links --}}
<div style="margin-top: 16px;">
    {{ $invoices->links() }}
</div>

@endsection