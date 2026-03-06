<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->enum('type', ['residential', 'business'])
                ->default('residential')
                ->after('phone_nbr');

            $table->foreignId('tariff_id')
                ->nullable()
                ->after('type')
                ->constrained('tariffs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tariff_id');
            $table->dropColumn('type');
        });
    }
};