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
        Schema::dropIfExists('admin_item_reviews');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('admin_item_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('rental_item_id');
            $table->string('reviewed_by_user');
            $table->string('comment', 500);
            $table->string('admin_review_status_id');
            $table->timestamps();
        });
    }
};
