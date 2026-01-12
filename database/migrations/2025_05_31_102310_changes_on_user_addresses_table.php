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

            $table->renameColumn('street_address', 'street');

            $table->dropColumn('address_line_1');
            $table->dropColumn('address_line_2');
            $table->dropColumn('expiry_date');
            $table->dropColumn('address_line_3');

            $table->string('city')->nullable()->change();
            $table->string('number')->after('street');
            $table->integer('country_id')->change();

            $table->string('country')->after('country_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {

            $table->renameColumn('street', 'street_address');

            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('address_line_3')->nullable();
            $table->dateTime('expiry_date')->nullable();

            $table->string('country_id')->change();
            $table->string('city')->change();

            $table->dropColumn('country');
            $table->dropColumn('number');
        });
    }
};
