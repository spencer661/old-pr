<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border: 1px solid #ccc; }
        .right { text-align: right; }
        .muted { color: #666; font-size: 12px; }
        .total { font-size: 16px; font-weight: bold; }
    </style>
</head>

<body>

@php
    // Your invoice.amount is AFTER discount (by design)
    $amountAfterDiscount = (float) ($invoice->amount ?? 0);

    $discountAmount = (float) ($invoice->discount_amount ?? 0);
    $discountRate   = (float) ($invoice->discount_rate ?? 0);

    // Original total before discount
    $originalTotal = $amountAfterDiscount + $discountAmount;

    $lateFeeAmount = (float) ($invoice->late_fee_amount ?? 0);
    $lateFeeRate   = (float) ($invoice->late_fee_rate ?? 0);

    // Final amount customer must pay now
    $finalDue = $amountAfterDiscount + $lateFeeAmount;
@endphp

<div class="header">
    <div class="title">INVOICE</div>
    <div class="muted">Electricity Billing System</div>
</div>

<table>
    <tr>
        <td><strong>Invoice Number</strong></td>
        <td>{{ $invoice->invoice_number }}</td>
    </tr>

    <tr>
        <td><strong>Customer</strong></td>
        <td>{{ $invoice->customer->firstname }} {{ $invoice->customer->lastname }}</td>
    </tr>

    <tr>
        <td><strong>Email</strong></td>
        <td>{{ $invoice->customer->email }}</td>
    </tr>

    <tr>
        <td><strong>Billing Period</strong></td>
        <td>
            {{ $invoice->billing_month_formatted }}
            ({{ $invoice->billing_month_name }})
            {{ $invoice->billing_year }}
        </td>
    </tr>

    <tr>
        <td><strong>Issue Date</strong></td>
        <td>{{ optional($invoice->issue_date)->format('Y-m-d') }}</td>
    </tr>

    <tr>
        <td><strong>Due Date</strong></td>
        <td>{{ optional($invoice->due_date)->format('Y-m-d') }}</td>
    </tr>

    <tr>
        <td><strong>Status</strong></td>
        <td>{{ $invoice->status }}</td>
    </tr>
</table>

<br>

<table>
    <tr>
        <td><strong>Consumption</strong></td>
        <td class="right">{{ number_format((float)$invoice->consumption, 2) }}</td>
    </tr>

    <tr>
        <td><strong>Price per Unit</strong></td>
        <td class="right">€{{ number_format((float)$invoice->price_per_unit, 4) }}</td>
    </tr>

    <tr>
        <td><strong>Net Amount</strong></td>
        <td class="right">€{{ number_format((float)$invoice->net_amount, 2) }}</td>
    </tr>

    <tr>
        <td><strong>VAT ({{ number_format((float)$invoice->vat, 2) }}%)</strong></td>
        <td class="right">€{{ number_format((float)$invoice->vat_amount, 2) }}</td>
    </tr>

    <tr>
        <td><strong>Original Total (before discount)</strong></td>
        <td class="right">€{{ number_format($originalTotal, 2) }}</td>
    </tr>

    @if($discountAmount > 0)
        <tr>
            <td><strong>Discount ({{ number_format($discountRate, 2) }}%)</strong></td>
            <td class="right">-€{{ number_format($discountAmount, 2) }}</td>
        </tr>
    @endif

    <tr>
        <td><strong>Invoice Amount (after discount)</strong></td>
        <td class="right">€{{ number_format($amountAfterDiscount, 2) }}</td>
    </tr>

    @if($lateFeeAmount > 0)
        <tr>
            <td><strong>Late Fee ({{ number_format($lateFeeRate, 2) }}%)</strong></td>
            <td class="right">+€{{ number_format($lateFeeAmount, 2) }}</td>
        </tr>
    @endif

    <tr>
        <td class="total"><strong>Final Amount Due</strong></td>
        <td class="right total"><strong>€{{ number_format($finalDue, 2) }}</strong></td>
    </tr>
</table>

</body>
</html>