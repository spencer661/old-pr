<?php

namespace App\Mail;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable implements ShouldQueue
{
    use SerializesModels;

    public int $invoiceId;

    public function __construct(Invoice $invoice)
    {
        // Store only the ID so the queued job is stable
        $this->invoiceId = $invoice->id;
    }

    public function build()
    {
        $invoice = Invoice::with('customer')->findOrFail($this->invoiceId);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
        ]);

        return $this->subject(
                'Invoice ' . $invoice->invoice_number . ' - Due ' . $invoice->due_date->format('d M Y')
            )
            ->view('emails.invoice')
            ->with([
                'invoice' => $invoice,
                // Remove viewUrl unless you create that route later
            ])
            ->attachData(
                $pdf->output(),
                'Invoice_' . $invoice->invoice_number . '.pdf',
                ['mime' => 'application/pdf']
            );
    }
}