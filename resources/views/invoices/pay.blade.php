<h2>Pay Invoice {{ $invoice->invoice_number }}</h2>

<p>
Customer: {{ $invoice->customer->firstname }} {{ $invoice->customer->lastname }}
</p>

<p>
Base amount: €{{ number_format($invoice->amount ?? 0, 2) }}
</p>

<p>
Late fee: €{{ number_format($invoice->late_fee_amount ?? 0, 2) }}
</p>

<p>
<strong>
Total due: €{{ number_format(($invoice->amount ?? 0) + ($invoice->late_fee_amount ?? 0), 2) }}
</strong>
</p>