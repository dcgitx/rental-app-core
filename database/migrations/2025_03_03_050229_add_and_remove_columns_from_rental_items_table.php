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
        Schema::table('rental_items', function (Blueprint $table) {
            $table->dropColumn('minimum_rental_period_by');
            $table->dropColumn('minimum_rental_period');
            $table->dropColumn('has_maximum_period');
            $table->dropColumn('has_minimum_period');
            $table->integer('minimum_rental_days')->default(0)->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_items', function (Blueprint $table) {
            //
        });
    }
};
