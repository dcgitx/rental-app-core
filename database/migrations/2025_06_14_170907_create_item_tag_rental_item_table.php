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
        Schema::create('item_tag_rental_item', function (Blueprint $table) {
            $table->foreignId('item_tag_id')->constrained()->onDelete('cascade');
            $table->foreignId('rental_item_id')->constrained()->onDelete('cascade');
            $table->unique(['item_tag_id', 'rental_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_tag_rental_item');
    }
};
