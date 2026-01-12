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
        Schema::create('cancelled_rentals', function (Blueprint $table) {
            $table->id()->from(90000);
            $table->string('cancelled_by');
            $table->string('item_owner_id');
            $table->string('requestor_id');
            $table->string('payment_id');
            $table->string('rental_item_id');
            $table->string('rental_item_title');

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->integer('total_days');

            $table->string('discount_code')->nullable();

            $table->integer('rental_price');
            $table->integer('platform_fee');
            $table->integer('vat');

            $table->double('vat_rate');

            $table->integer('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancelled_rentals');
    }
};
