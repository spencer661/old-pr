<?php

namespace App\Console\Commands;

use App\Mail\InvoiceMail;
use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'invoices:generate-monthly
        {--year= : Billing year (default: current year)}
        {--month= : Billing month 1-12 (default: current month)}
        {--dueDays=14 : Due date = issue date + N days}';

    protected $description = 'Generate and auto-send invoices for all active customers for a given month/year';

    public function handle(): int
    {
        $year  = (int) ($this->option('year')  ?: now()->year);
        $month = (int) ($this->option('month') ?: now()->month);
        $dueDays = (int) $this->option('dueDays');

        if ($month < 1 || $month > 12) {
            $this->error('Month must be between 1 and 12.');
            return self::FAILURE;
        }

        $issueDate = now()->toDateString();
        $dueDate   = now()->addDays($dueDays)->toDateString();

        $created = 0;
        $skipped = 0;
        $sent    = 0;

        Customer::query()
            ->where('is_active', true)
            ->whereNotNull('email')
            ->chunkById(200, function ($customers) use ($year, $month, $issueDate, $dueDate, &$created, &$skipped, &$sent) {
                foreach ($customers as $customer) {

                    // Skip if customer has no billing defaults
                    if ($customer->default_price_per_unit <= 0) {
                        $skipped++;
                        continue;
                    }

                    // Prevent duplicates (extra safety; DB unique also protects)
                    $exists = Invoice::query()
                        ->where('customer_id', $customer->id)
                        ->where('billing_year', $year)
                        ->where('billing_month', $month)
                        ->exists();

                    if ($exists) {
                        $skipped++;
                        continue;
                    }

                    $invoice = DB::transaction(function () use ($customer, $year, $month, $issueDate, $dueDate) {
                        return Invoice::create([
                            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(str()->random(6)),
                            'customer_id'    => $customer->id,

                            'billing_year'   => $year,
                            'billing_month'  => $month,

                            'consumption'    => $customer->default_consumption,
                            'price_per_unit' => $customer->default_price_per_unit,
                            'vat'            => $customer->default_vat,

                            'issue_date'     => $issueDate,
                            'due_date'       => $dueDate,

                            'status'         => Invoice::STATUS_DRAFT,
                        ]);
                    });

                    $created++;

                    // Send after commit (queued)
                    DB::afterCommit(function () use ($invoice, $customer, &$sent) {
                        $invoice->loadMissing('customer');

                        Mail::to($customer->email)->queue(new InvoiceMail($invoice));

                        $invoice->update([
                            'status'  => Invoice::STATUS_SENT,
                            'sent_at' => now(),
                        ]);

                        $sent++;
                    });
                }
            });

        $this->info("Done. Created: {$created}, Sent: {$sent}, Skipped: {$skipped}");
        return self::SUCCESS;
    }
}