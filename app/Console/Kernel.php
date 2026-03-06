<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // ✅ 1) Monthly invoice generation + sending (1st day of month)
        $schedule->command('invoices:generate-monthly')
            ->monthlyOn(1, '09:00')
            ->timezone('Europe/Brussels');

        // ✅ 2) Daily overdue reminder job 
        $schedule->call(function () {
            $invoices = \App\Models\Invoice::with('customer')
                ->unpaid()
                ->whereDate('due_date', '<', now())
                ->whereHas('customer', function ($q) {
                    $q->whereNotNull('email')->where('email', '!=', '');
                })
                ->where(function ($q) {
                    $q->whereNull('last_reminded_at')
                      ->orWhere('last_reminded_at', '<=', now()->subDays(7));
                })
                ->get();

            foreach ($invoices as $invoice) {
                Mail::to($invoice->customer->email)
                    ->queue(new \App\Mail\ReminderMail($invoice));

                $invoice->update([
                    'status'           => \App\Models\Invoice::STATUS_OVERDUE,
                    'last_reminded_at' => now(),
                    'reminder_count'   => ($invoice->reminder_count ?? 0) + 1,
                ]);
            }
        })->dailyAt('09:00')->timezone('Europe/Brussels');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
    }
}