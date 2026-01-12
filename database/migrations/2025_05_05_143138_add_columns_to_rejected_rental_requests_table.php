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
            $table->string('item_owner_id')->after('id');
            $table->renameColumn('user_id', 'requestor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rejected_rental_requests', function (Blueprint $table) {
            $table->dropColumn('item_owner_id');
            $table->renameColumn('requestor_id', 'user_id');
        });
    }
};
