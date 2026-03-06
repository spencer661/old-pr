<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number')->unique();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->boolean('is_yearly')->default(false);

            $table->unsignedSmallInteger('billing_year');
            $table->unsignedTinyInteger('billing_month');

            // Snapshot billing inputs (keep history even if customer defaults change later)
            $table->decimal('consumption', 10, 2)->default(0);
            $table->decimal('price_per_unit', 10, 4)->default(0);

            // VAT on the invoice (actual VAT used)
            $table->decimal('vat', 5, 2)->default(21);

            // Total invoice amount (can be calculated later)
            $table->decimal('amount', 10, 2)->nullable();

            // Draft = created but not finalized/sent yet
            $table->string('status')->default('draft');

            // Dates
            $table->date('issue_date')->default(DB::raw('CURRENT_DATE'));
            $table->date('due_date');

            // Tracking
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();          // ✅ add
            $table->timestamp('paid_at')->nullable();

            // Reminder tracking
            $table->boolean('is_reminded')->default(false);
            $table->unsignedInteger('reminder_count')->default(0); // ✅ add
            $table->timestamp('last_reminded_at')->nullable();     // ✅ add

            $table->timestamps();

            // Prevent duplicates: 1 invoice per customer per billing period
            $table->unique(
                ['customer_id', 'billing_year', 'billing_month'],
                'inv_customer_period_unique'
            );

            // Helpful indexes
            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};