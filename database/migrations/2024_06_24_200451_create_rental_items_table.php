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
        Schema::create('rental_items', function (Blueprint $table) {
            $table->id()->from(103695);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('item_condition_id');
            $table->string('rental_type_id');
            $table->string('rental_category_id');
            $table->string('cancellation_policy_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('price_per_hour');
            $table->integer('price_per_day');
            $table->integer('price_per_week');
            $table->integer('price_per_month');
            $table->boolean('has_minimum_period')->default(false);
            $table->boolean('has_maximum_period')->default(false);
            $table->string('minimum_rental_period')->nullable();
            $table->string('minimum_rental_period_by')->nullable();
            $table->string('late_tolerance')->nullable();
            $table->string('late_tolerance_per')->nullable();
            $table->string('min_rental')->nullable();
            $table->string('min_per')->nullable();
            $table->string('max_rental')->nullable();
            $table->string('max_per')->nullable();
            $table->boolean('owner_can_transport')->default(false);
            $table->string('transport_radius')->nullable();
            $table->integer('transport_fixed_price')->nullable();
            $table->integer('transport_km_price')->nullable();
            $table->string('default_currency')->default('EUR');
            $table->boolean('is_active')->default(true);
            $table->boolean('pending_review')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_items');
    }
};
