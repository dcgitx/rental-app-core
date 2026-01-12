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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('stripe_session_id');
            $table->string('stripe_payment_intent_id')->nullable();
            $table->string('related_payment_id')->nullable();
            $table->string('type');
            $table->string('currency');
            $table->integer('value');
            $table->integer('vat_value')->nullable();
            $table->decimal('vat_rate', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
