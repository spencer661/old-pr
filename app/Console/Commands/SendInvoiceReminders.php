<?php

namespace App\Console\Commands;

use App\Mail\ReminderMail;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendInvoiceReminders extends Command
{
    protected $signature = 'invoices:send-reminders {--cooldown=7} {--dry}';
    protected $description = 'Send reminder emails for overdue invoices with cooldown protection and late fee policy';

    public function handle(): int
    {
        $cooldownDays = (int) $this->option('cooldown');
        $dry          = (bool) $this->option('dry');

        $stats = [
            'eligible_seen' => 0,
            'processed'     => 0,
            'sent'          => 0,
            'skipped_claim' => 0,
            'skipped_email' => 0,
            'skipped_limit' => 0,
            'late_fee_set'  => 0,
            'errors'        => 0,
        ];

        $runId = now()->format('Ymd_His');

        Log::info('Reminder run started', [
            'run_id'   => $runId,
            'cooldown' => $cooldownDays,
            'dry'      => $dry,
        ]);

        Invoice::query()
            ->with('customer')
            ->unpaid()
            ->whereDate('due_date', '<', now())
            ->where('reminder_count', '<', 3) // stop after 3rd reminder
            ->whereHas('customer', function ($q) {
                $q->whereNotNull('email')
                  ->where('email', '!=', '');
            })
            ->where(function ($q) use ($cooldownDays) {
                $q->whereNull('last_reminded_at')
                  ->orWhere('last_reminded_at', '<=', now()->subDays($cooldownDays));
            })
            ->chunkById(200, function ($invoices) use (&$stats, $dry, $cooldownDays, $runId) {

                foreach ($invoices as $invoice) {
                    $stats['eligible_seen']++;

                    try {
                        DB::transaction(function () use ($invoice, $cooldownDays, $dry, &$stats, $runId) {

                            // Reload + lock row to avoid double-send
                            $fresh = Invoice::with('customer')
                                ->whereKey($invoice->id)
                                ->lockForUpdate()
                                ->first();

                            if (!$fresh) {
                                return;
                            }

                            // Stop if already at final reminder
                            if (((int) ($fresh->reminder_count ?? 0)) >= 3) {
                                $stats['skipped_limit']++;
                                return;
                            }

                            // Re-check cooldown inside transaction
                            $cooldownOk = $fresh->last_reminded_at === null
                                || $fresh->last_reminded_at->lte(now()->subDays($cooldownDays));

                            if (!$cooldownOk) {
                                $stats['skipped_claim']++;
                                return;
                            }

                            $email = $fresh->customer?->email;

                            if (!$email) {
                                $stats['skipped_email']++;
                                return;
                            }

                            $nextReminderNumber = ((int) ($fresh->reminder_count ?? 0)) + 1;

                            // Update reminder tracking first
                            $fresh->update([
                                'status'           => Invoice::STATUS_OVERDUE,
                                'last_reminded_at' => now(),
                                'reminder_count'   => $nextReminderNumber,
                                'is_reminded'      => true,
                            ]);

                            $stats['processed']++;

                            // Late fee policy:
                            // 1st reminder = 0%
                            // 2nd reminder = 8%
                            // 3rd reminder = 12%
                            $newRate = 0;

                            if ($nextReminderNumber === 2) {
                                $newRate = 8;
                            } elseif ($nextReminderNumber === 3) {
                                $newRate = 12;
                            }

                            $currentRate = (float) ($fresh->late_fee_rate ?? 0);

                            if ($newRate > 0 && $newRate > $currentRate) {
                                $baseAmount = (float) ($fresh->amount ?? 0);
                                $feeAmount  = round($baseAmount * ($newRate / 100), 2);

                                $fresh->update([
                                    'late_fee_rate'       => $newRate,
                                    'late_fee_amount'     => $feeAmount,
                                    'late_fee_applied_at' => now(),
                                ]);

                                $stats['late_fee_set']++;
                            }

                            // Queue mail only after transaction commits successfully
                            if (!$dry) {
                                DB::afterCommit(function () use ($email, $fresh) {
                                    Mail::to($email)->queue(new ReminderMail($fresh));
                                });

                                $stats['sent']++;
                            }

                            Log::info('Reminder processed', [
                                'run_id'          => $runId,
                                'invoice_id'      => $fresh->id,
                                'invoice_number'  => $fresh->invoice_number,
                                'customer_email'  => $email,
                                'reminder_number' => $nextReminderNumber,
                                'late_fee_rate'   => (float) ($fresh->late_fee_rate ?? 0),
                                'late_fee_amount' => (float) ($fresh->late_fee_amount ?? 0),
                            ]);
                        });

                    } catch (\Throwable $e) {
                        $stats['errors']++;

                        Log::error('Reminder error', [
                            'run_id'     => $runId,
                            'invoice_id' => $invoice->id,
                            'message'    => $e->getMessage(),
                        ]);
                    }
                }
            });

        Log::info('Reminder run finished', [
            'run_id' => $runId,
            'stats'  => $stats,
        ]);

        $this->info("Reminder run {$runId}: " . json_encode($stats));

        return $stats['errors'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}