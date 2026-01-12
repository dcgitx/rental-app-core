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
            $table->string('slug')->nullable()->change();
            $table->dropColumn('rental_category_id');
            $table->dropColumn('rental_type_id');
            $table->dropColumn('owner_can_transport');
            $table->dropColumn('transport_km_price');
            $table->dropColumn('transport_fixed_price');
            $table->dropColumn('transport_radius');
            $table->dropColumn('late_tolerance_per');
            $table->dropColumn('late_tolerance');
            $table->dropColumn('price_per_hour');
            $table->dropColumn('max_per');
            $table->dropColumn('max_rental');
            $table->dropColumn('min_per');
            $table->dropColumn('min_rental');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_items', function (Blueprint $table) {
            $table->string('slug')->change();
            $table->string('rental_category_id');
            $table->string('rental_type_id');
            $table->boolean('owner_can_transport')->default(false);
            $table->integer('transport_km_price')->nullable();
            $table->integer('transport_fixed_price')->nullable();
            $table->string('transport_radius')->nullable();
            $table->string('late_tolerance_per')->nullable();
            $table->string('late_tolerance')->nullable();
            $table->integer('price_per_hour')->nullable();
            $table->string('max_per')->nullable();
            $table->string('max_rental');
            $table->string('min_per');
            $table->string('min_rental');
        });
    }
};
