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
        Schema::table('item_transactions', function (Blueprint $table) {
            $table->string('comment')->nullable()->after('transaction_type');
            $table->string('to_status')->nullable()->after('transaction_type');
            $table->string('from_status')->nullable()->after('transaction_type');
            $table->string('rental_request_id')->nullable()->after('transaction_type');
            $table->string('rental_id')->nullable()->after('transaction_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_transactions', function (Blueprint $table) {
            $table->dropColumn('rental_request_id');
            $table->dropColumn('rental_id');
            $table->dropColumn('comment');
            $table->dropColumn('from_status');
            $table->dropColumn('to_status');
        });
    }
};
