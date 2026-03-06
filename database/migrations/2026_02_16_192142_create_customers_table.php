<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {

            $table->id();

            $table->string('firstname');
            $table->string('lastname');

            $table->string('email')->unique();

            $table->string('phone_nbr')->nullable();

            $table->decimal('default_consumption', 10, 2)->default(0);
            $table->decimal('default_price_per_unit', 10, 4)->default(0);

            $table->decimal('default_vat', 5, 2)->default(21);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
