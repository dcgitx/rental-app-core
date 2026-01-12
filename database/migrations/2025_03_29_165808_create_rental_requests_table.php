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
        Schema::create('rental_requests', function (Blueprint $table) {
            $table->id(60000);

            $table->foreignId('user_id')->constrained();
            $table->foreignId('rental_item_id')->constrained();

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->integer('total_days');
            $table->integer('rental_price');
            $table->integer('platform_fee');
            $table->integer('vat');

            $table->double('vat_rate');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_requests');
    }
};
