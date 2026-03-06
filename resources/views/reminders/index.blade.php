@extends('layouts.app')

@section('content')
    <h2>Send Reminders</h2>

    @if(session('success'))
        <div style="padding:10px; border:1px solid #28a745; color:#155724; margin:10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('reminders.send') }}">
        @csrf
        <button type="submit">Send Reminder Emails</button>
    </form>

    <hr>

    <h3>Eligible Overdue Invoices (cooldown 7 days)</h3>

    @if($invoices->count() === 0)
        <p>No invoices eligible for reminders.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Last Reminded</th>
                <th>Preview</th>
            </tr>

            @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->customer->firstname }} {{ $invoice->customer->lastname }}</td>
                    <td>{{ $invoice->customer->email }}</td>
                    <td>{{ $invoice->due_date?->format('Y-m-d') }}</td>
                    <td>{{ $invoice->status }}</td>
                    <td>{{ $invoice->last_reminded_at?->format('Y-m-d H:i') ?? '-' }}</td>
                    <td><a href="{{ route('reminders.preview', $invoice) }}"target="_blank"class="btn btn-sm btn-secondary">Preview Email</a></td>
                </tr>
            @endforeach
        </table>

        <div style="margin-top: 10px;">
            {{ $invoices->links() }}
        </div>
    @endif
@endsection