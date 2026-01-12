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
        Schema::create('completed_rentals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained();
            $table->foreignId('rental_item_id')->constrained();

            $table->dateTime('rental_request_date');
            $table->dateTime('rental_request_start');
            $table->dateTime('rental_request_end');
            $table->dateTime('rental_actual_start')->nullable();
            $table->dateTime('rental_actual_end')->nullable();

            $table->integer('total_days');
            $table->integer('rental_price');
            $table->integer('platform_fee');
            $table->integer('vat');

            $table->double('vat_rate');

            $table->integer('final_total_days');
            $table->integer('final_rental_price');
            $table->integer('final_platform_fee');
            $table->integer('final_vat');
            $table->integer('final_total_price');
            $table->integer('late_return_fee_amount')->default(0);

            $table->boolean('late_return_fee_applied')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('completed_rentals');
    }
};
