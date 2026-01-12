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
        Schema::table('rental_categories', function (Blueprint $table) {
            $table->string('lister_fee')->nullable()->after('is_active');
            $table->string('renter_fee')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_categories', function (Blueprint $table) {
            $table->dropColumn('lister_fee');
            $table->dropColumn('renter_fee');
        });
    }
};
