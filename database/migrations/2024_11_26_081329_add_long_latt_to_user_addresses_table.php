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
            $table->decimal('latitude', 10, 8)->nullable()->after('address_name');  // Precision for latitude
            $table->decimal('longitude', 11, 8)->nullable()->after('address_name'); // Precision for longitude
            $table->geometry('location', subtype: 'point', srid: 0)->nullable()->after('address_name');

            // Add a spatial index
            // $table->spatialIndex('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            //
        });
    }
};
