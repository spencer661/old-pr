<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceMail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Promotion;
use App\Models\Tariff;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')
            ->latest()
            ->paginate(20);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Generator page (Generate Monthly Invoices form)
     */
    public function create()
    {
        return view('invoices.create');
    }

    /**
     * Generate invoices for ALL active customers for a given month/year
     * and auto-send them by email.
     *
     * Amount logic:
     * 1) subtotal = consumption * tariff.price_per_unit
     * 2) totalWithVat = subtotal + VAT%
     * 3) discount applied (promotion) => amount stored in invoice.amount
     * 4) late fees are applied later by reminders (based on reminder count)
     */
    public function generateMonthly(Request $request)
    {
        $validated = $request->validate([
            'month'   => ['required', 'integer', 'between:1,12'],
            'year'    => ['required', 'integer', 'between:2000,2100'],
            'dueDays' => ['required', 'integer', 'between:1,60'],
        ]);

        $month   = (int) $validated['month'];
        $year    = (int) $validated['year'];
        $dueDays = (int) $validated['dueDays'];

        $issueDate = now()->startOfDay();
        $dueDate   = now()->addDays($dueDays)->startOfDay();

        $created = 0;
        $skipped = 0;
        $sent    = 0;

        Customer::query()
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->chunkById(200, function ($customers) use (
                $month,
                $year,
                $issueDate,
                $dueDate,
                &$created,
                &$skipped,
                &$sent
            ) {
                foreach ($customers as $customer) {

                    // Skip duplicates (one invoice per customer per month/year)
                    $exists = Invoice::query()
                        ->where('customer_id', $customer->id)
                        ->where('billing_year', $year)
                        ->where('billing_month', $month)
                        ->exists();

                    if ($exists) {
                        $skipped++;
                        continue;
                    }

                    // Consumption still comes from customer defaults (or 0)
                    $consumption = (float) ($customer->default_consumption ?? 0);

                    // Determine customer type (residential/business)
                    $type = $customer->type ?? 'residential';

                    // 1) Choose tariff:
                    //    - customer assigned tariff (tariff_id)
                    //    - else latest active tariff for their type
                    $tariff = $customer->tariff;

                    if (!$tariff) {
                        $tariff = Tariff::query()
                            ->where('is_active', true)
                            ->where('customer_type', $type)
                            ->orderByDesc('id')
                            ->first();
                    }

                    // Fallback to customer defaults if no tariff exists
                    $pricePerUnit = $tariff
                        ? (float) $tariff->price_per_unit
                        : (float) ($customer->default_price_per_unit ?? 0);

                    $vatPercent = $tariff
                        ? (float) $tariff->vat
                        : (float) ($customer->default_vat ?? 0);

                    // If still no pricing, skip
                    if ($pricePerUnit <= 0) {
                        $skipped++;
                        continue;
                    }

                    // 2) Compute total WITH VAT (original total before discount)
                    $subtotal     = $consumption * $pricePerUnit;
                    $totalWithVat = $subtotal * (1 + ($vatPercent / 100));
                    $totalWithVat = round($totalWithVat, 2);

                    // 3) Find applicable promotion and compute discount
                    $promo = Promotion::currentlyActive()
                        ->where(function ($q) use ($type) {
                            $q->where('customer_type', 'all')
                              ->orWhere('customer_type', $type);
                        })
                        ->latest()
                        ->first();

                    $discountRate  = $promo ? (float) $promo->discount_rate : 0;
                    $discountFixed = $promo ? (float) $promo->discount_fixed : 0;

                    // discount = % of total + fixed
                    $discountAmount = round(($totalWithVat * ($discountRate / 100)) + $discountFixed, 2);

                    // cap so invoice never goes negative
                    $discountAmount = min($discountAmount, $totalWithVat);

                    // 4) Final invoice amount stored (after discount, before late fees)
                    $amount = round($totalWithVat - $discountAmount, 2);

                    $invoice = DB::transaction(function () use (
                        $customer,
                        $month,
                        $year,
                        $issueDate,
                        $dueDate,
                        $consumption,
                        $pricePerUnit,
                        $vatPercent,
                        $discountRate,
                        $discountAmount,
                        $amount
                    ) {
                        return Invoice::create([
                            'invoice_number' => $this->generateInvoiceNumber(),
                            'customer_id'    => $customer->id,

                            'billing_year'   => $year,
                            'billing_month'  => $month,

                            // Snapshot fields
                            'consumption'    => $consumption,
                            'price_per_unit' => $pricePerUnit,
                            'vat'            => $vatPercent,

                            // Discounts (promotion)
                            'discount_rate'   => $discountRate,
                            'discount_amount' => $discountAmount,

                            // Amount AFTER discount, BEFORE late fees
                            'amount'         => $amount,

                            'is_yearly'      => false,
                            'is_reminded'    => false,

                            'issue_date'     => $issueDate,
                            'due_date'       => $dueDate,

                            'status'         => Invoice::STATUS_DRAFT,
                        ]);
                    });

                    $created++;

                    // Queue invoice email AFTER commit
                    DB::afterCommit(function () use ($customer, $invoice, &$sent) {
                        Mail::to($customer->email)->queue(new InvoiceMail($invoice));

                        $invoice->update([
                            'status'  => Invoice::STATUS_SENT,
                            'sent_at' => now(),
                        ]);

                        $sent++;
                    });
                }
            });

        return redirect()
            ->route('invoices.create')
            ->with('success', "Done. Created: {$created}, Sent: {$sent}, Skipped: {$skipped}.");
    }

    public function previewEmail(Invoice $invoice)
    {
        $invoice->load('customer');

        return view('invoices.email_preview', [
            'invoice' => $invoice,
            'pdfPreviewUrl' => route('invoices.pdfPreview', $invoice),
        ]);
    }

    public function pdfPreview(Invoice $invoice)
    {
        $invoice->load('customer');

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
        ]);

        return $pdf->stream($invoice->invoice_number . '.pdf');
    }

    /**
     * Payment page for "Pay Now" button in reminder email.
     * For demo: just show invoice totals.
     */
    public function pay(Invoice $invoice)
    {
        $invoice->load('customer');

        // If already paid/void, show inactive page (optional)
        if ($invoice->status === Invoice::STATUS_PAID) {
            return view('invoices.pay_inactive', ['message' => 'This invoice has already been paid.']);
        }

        if ($invoice->status === Invoice::STATUS_VOID) {
            return view('invoices.pay_inactive', ['message' => 'This payment link is no longer active.']);
        }

        return view('invoices.pay', [
            'invoice' => $invoice,
        ]);
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}