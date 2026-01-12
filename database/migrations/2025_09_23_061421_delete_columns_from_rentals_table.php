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
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('final_total_days');
            $table->dropColumn('final_rental_price');
            $table->dropColumn('final_platform_fee');
            $table->dropColumn('final_vat');
            $table->dropColumn('final_total_price');
            $table->dropColumn('late_return_fee_amount')->default(0);

            $table->dropColumn('late_return_fee_applied')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            //
        });
    }
};
