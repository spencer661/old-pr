<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('late_fee_rate', 5, 2)->default(0)->after('vat');     // 0, 8, 12
            $table->decimal('late_fee_amount', 10, 2)->default(0)->after('late_fee_rate');
            $table->timestamp('late_fee_applied_at')->nullable()->after('late_fee_amount');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['late_fee_rate', 'late_fee_amount', 'late_fee_applied_at']);
        });
    }
};