<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>

@php
    // Reminder number BEFORE command increments it
    $reminderNumber = ($invoice->reminder_count ?? 0) + 1;

    $baseAmount  = (float) ($invoice->amount ?? 0);
    $lateRate    = (float) ($invoice->late_fee_rate ?? 0);
    $lateAmount  = (float) ($invoice->late_fee_amount ?? 0);
    $totalDue    = $baseAmount + $lateAmount;

    // Payment link (requires route invoices.pay)
    $payUrl = route('invoices.pay', $invoice);
@endphp

<h2 style="color:#d9534f;">
    Payment Reminder – Invoice {{ $invoice->invoice_number }}
</h2>

<p>
Dear {{ $invoice->customer->firstname }} {{ $invoice->customer->lastname }},
</p>

<p>
Your electricity invoice is currently
<strong style="color:red;">OVERDUE</strong>.
</p>

<hr>

<p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>

<p><strong>Billing Period:</strong>
{{ $invoice->billing_month_formatted }}
({{ $invoice->billing_month_name }})
{{ $invoice->billing_year }}
</p>

<p><strong>Due Date:</strong>
<span style="color:red;">
{{ $invoice->due_date->format('Y-m-d') }}
</span>
</p>

<hr>

{{-- ================= REMINDER MESSAGE ================= --}}

@if($reminderNumber === 1)

    <p>
        This is your <strong>first reminder</strong>.
    </p>

    <p>
        Please note: if payment is not received,
        <strong>late fees will be applied</strong> as follows:
    </p>

    <ul>
        <li>8% after the second reminder</li>
        <li>12% total after the final (third) reminder</li>
    </ul>

@elseif($reminderNumber === 2)

    <p>
        This is your <strong>second reminder</strong>.
    </p>

    <p style="color:red;">
        A late fee of <strong>8%</strong> has now been applied.
    </p>

@elseif($reminderNumber === 3)

    <p>
        <strong>FINAL REMINDER</strong>
    </p>

    <p style="color:red;">
        The total late fee is now <strong>12%</strong>.
        Please pay immediately to avoid further action.
    </p>

@endif

<hr>

{{-- ================= AMOUNTS ================= --}}

<p><strong>Base Amount:</strong> €{{ number_format($baseAmount, 2) }}</p>

@if($lateRate > 0)
    <p><strong>Late Fee ({{ $lateRate }}%):</strong>
        €{{ number_format($lateAmount, 2) }}
    </p>
@endif

<p>
<strong style="font-size:18px;">
Total Amount Due: €{{ number_format($totalDue, 2) }}
</strong>
</p>

{{-- ================= PAY NOW BUTTON ================= --}}

<p style="text-align:center; margin: 25px 0;">
    <a href="{{ $payUrl }}"
       style="
         background:#28a745;
         color:#ffffff;
         padding:12px 18px;
         border-radius:6px;
         text-decoration:none;
         font-weight:bold;
         display:inline-block;
       ">
       Pay Now
    </a>
</p>

<p style="text-align:center; font-size:12px; color:#666;">
    Or copy this link: {{ $payUrl }}
</p>

<hr>

<p>
If you have already made the payment, please disregard this message.
</p>

<br>

<p>
Kind regards,<br>
Finance Department
</p>

</body>
</html>