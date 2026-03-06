@extends('layouts.app')

@section('content')
    <h2>Email Preview: {{ $invoice->invoice_number }}</h2>

    <p>
        <strong>To:</strong> {{ $invoice->customer->email ?? 'No email' }} <br>
        <strong>Subject:</strong> Electricity Invoice - {{ $invoice->invoice_number }}
    </p>

    <hr>

    <div style="border:1px solid #ccc; padding:16px; margin:16px 0;">
        @include('emails.invoice', ['invoice' => $invoice])
    </div>

    <p>
        <a href="{{ $pdfPreviewUrl }}" target="_blank">Preview Attached PDF</a>
    </p>
    <p>
        <a href="{{ route('invoices.index') }}">Back to Invoices</a>
    </p>
    
@endsection