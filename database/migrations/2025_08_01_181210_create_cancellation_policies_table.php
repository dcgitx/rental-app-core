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
        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
            $table->integer('30_day_refund')->default(100);
            $table->integer('14_day_refund')->default(100);
            $table->integer('7_day_refund')->default(100);
            $table->integer('sub_7_day_refund')->default(100);
            $table->integer('sub_1_day_refund')->default(0);
            $table->boolean('is_active');
            $table->string('created_by')->nullable();
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->string('updated_by')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancellation_policies');
    }
};
