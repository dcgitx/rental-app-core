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
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('address_line_3')->nullable()->after('address_line_2');
            $table->string('country_id')->nullable()->after('country');

            $table->dropColumn('temporary_address');

            $table->renameColumn('order_count', 'rental_count');
            $table->renameColumn('primary_address', 'is_default');

            $table->boolean('is_active')->default(true)->after('is_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn('address_line_3');
            $table->dropColumn('country_id');
            $table->dropColumn('is_active');

            $table->boolean('temporary_address')->default(false);

            $table->renameColumn('rental_count', 'order_count');
            $table->renameColumn('is_default', 'primary_address');
        });
    }
};
