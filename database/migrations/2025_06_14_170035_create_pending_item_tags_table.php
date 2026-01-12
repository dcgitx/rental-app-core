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
        Schema::create('pending_item_tags', function (Blueprint $table) {
            $table->id();
            $table->string('rental_item_id');
            $table->string('mid');
            $table->string('description');
            $table->double('score');
            $table->double('topicality');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pending_item_tags');
    }
};
