<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>

@php
    // Stored in DB
    $afterDiscount = (float) ($invoice->amount ?? 0);
    $discountAmount = (float) ($invoice->discount_amount ?? 0);
    $discountRate   = (float) ($invoice->discount_rate ?? 0);

    // Original total before discount
    $originalTotal = $afterDiscount + $discountAmount;

    // Late fee snapshot (may be 0 for newly sent invoices)
    $lateFeeAmount = (float) ($invoice->late_fee_amount ?? 0);
    $lateFeeRate   = (float) ($invoice->late_fee_rate ?? 0);

    // Final due now
    $finalDue = $afterDiscount + $lateFeeAmount;
@endphp

<h2>
    Electricity Invoice - {{ $invoice->invoice_number }}
</h2>

<p>
    Dear {{ $invoice->customer->firstname }} {{ $invoice->customer->lastname }},
</p>

<p>
    Please find attached your electricity invoice for
    <strong>{{ $invoice->billing_month_formatted }} ({{ $invoice->billing_month_name }}) {{ $invoice->billing_year }}</strong>.
</p>

<hr>

<p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
<p><strong>Issue Date:</strong> {{ optional($invoice->issue_date)->format('Y-m-d') }}</p>
<p><strong>Due Date:</strong> <strong>{{ optional($invoice->due_date)->format('Y-m-d') }}</strong></p>

<hr>

<h3>Amount Summary</h3>

<p><strong>Original Total (before discount):</strong> €{{ number_format($originalTotal, 2) }}</p>

@if($discountAmount > 0)
    <p>
        <strong>Discount ({{ number_format($discountRate, 2) }}%):</strong>
        -€{{ number_format($discountAmount, 2) }}
    </p>
@endif

<p><strong>Invoice Amount (after discount):</strong> €{{ number_format($afterDiscount, 2) }}</p>

@if($lateFeeAmount > 0)
    <p>
        <strong>Late Fee ({{ number_format($lateFeeRate, 2) }}%):</strong>
        +€{{ number_format($lateFeeAmount, 2) }}
    </p>
@endif

<p style="font-size:18px;">
    <strong>Final Amount Due:</strong> €{{ number_format($finalDue, 2) }}
</p>

<hr>

<p>
    Kindly ensure payment before the due date.
</p>

<p style="color:#b36b00;">
    <strong>Late fee policy:</strong>
    After the first reminder there is no fee, but it serves as a warning.
    After the second reminder an 8% late fee is added.
    After the third (final) reminder an additional 4% is added (12% total).
</p>

<p>
    Kind regards,<br>
    Finance Department
</p>

</body>
</html>