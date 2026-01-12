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
        Schema::table('rejected_rental_requests', function (Blueprint $table) {
            $table->integer('total_price')->after('vat_rate');
            $table->string('discount_code')->after('total_days')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rejected_rental_requests', function (Blueprint $table) {
            $table->dropColumn('total_price');
            $table->dropColumn('discount_code');
        });
    }
};
