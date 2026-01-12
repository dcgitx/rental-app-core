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
            $table->string('status')->after('id');

            $table->integer('lister_fee')->default(0)->after('platform_fee');

            $table->renameColumn('rental_request_start', 'start_date');
            $table->renameColumn('rental_request_end', 'end_date');

            $table->dropColumn('rental_request_date');
            $table->dropColumn('rental_actual_start');
            $table->dropColumn('rental_actual_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dateTime('rental_request_date')->after('rental_item_title');
            $table->dateTime('rental_actual_end')->nullable()->after('end_date');
            $table->dateTime('rental_actual_start')->nullable()->after('end_date');

            $table->dropColumn('status');
            $table->dropColumn('lister_fee');

            $table->renameColumn('start_date', 'rental_request_start');
            $table->renameColumn('end_date', 'rental_request_end');
        });
    }
};
