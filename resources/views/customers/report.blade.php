@extends('layouts.app')

@section('content')

<h2>Customer Invoice & Payment Tracking</h2>

@foreach($customers as $customer)

    <div style="border:1px solid #ccc; padding:15px; margin-bottom:20px;">

        <h4>
            {{ $customer->firstname }} {{ $customer->lastname }}
            <small style="color:#666;">({{ $customer->email }})</small>
        </h4>

        @if($customer->invoices->isEmpty())
            <p>No invoices.</p>
        @else

            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Paid At</th>
                        <th>Reminder Count</th>
                        <th>Last Reminded At</th>
                        <th>Late Fee %</th>
                        <th>Late Fee €</th>
                        <th>Original Amount €</th>
                        <th>Final Amount €</th>
                        <th>PDF</th>
                        <th>Reminder Email</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($customer->invoices as $invoice)

                    @php
                        $original = (float) ($invoice->amount ?? 0);
                        $lateRate = (float) ($invoice->late_fee_rate ?? 0);
                        $lateFee  = (float) ($invoice->late_fee_amount ?? 0);
                        $final    = $original + $lateFee;
                    @endphp

                    <tr style="{{ $invoice->status === 'overdue' ? 'background:#fff3f3;' : '' }}">

                        <td>{{ $invoice->invoice_number }}</td>

                        <td>
                            {{ $invoice->billing_month_formatted ?? '-' }}
                            /
                            {{ $invoice->billing_year ?? '-' }}
                        </td>

                        <td>{{ $invoice->status }}</td>

                        <td>{{ optional($invoice->due_date)->format('Y-m-d') ?? '-' }}</td>

                        <td>{{ optional($invoice->paid_at)->format('Y-m-d H:i') ?? '-' }}</td>

                        <td>{{ $invoice->reminder_count ?? 0 }}</td>

                        <td>
                            {{ optional($invoice->last_reminded_at)->format('Y-m-d H:i') ?? '-' }}
                        </td>

                        <td>{{ number_format($lateRate, 2) }}%</td>

                        <td>€{{ number_format($lateFee, 2) }}</td>

                        <td>€{{ number_format($original, 2) }}</td>

                        <td>
                            <strong>€{{ number_format($final, 2) }}</strong>
                        </td>

                        <td>
                            <a href="{{ route('invoices.pdfPreview', $invoice) }}" target="_blank">
                                PDF
                            </a>
                        </td>

                        <td>
                            <a href="{{ route('reminders.preview', $invoice) }}" target="_blank">
                                Preview
                            </a>
                        </td>

                    </tr>

                @endforeach
                </tbody>
            </table>

        @endif

    </div>

@endforeach

{{ $customers->links() }}

@endsection