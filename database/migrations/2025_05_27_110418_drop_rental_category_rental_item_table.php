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
        Schema::dropIfExists('rental_category_rental_item');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('rental_category_rental_item', function (Blueprint $table) {
            $table->foreignId('rental_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('rental_item_id')->constrained()->onDelete('cascade');
        });
    }
};
