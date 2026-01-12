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
        Schema::table('conversation_user', function (Blueprint $table) {
            $table->foreignId('rental_id')->nullable()->constrained()->cascadeOnDelete()->after('user_id');
            $table->timestamp('last_reminder_sent_at')->nullable()->after('last_read_at');
            $table->boolean('reminders_complete')->default(false)->after('last_reminder_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversation_user', function (Blueprint $table) {
            $table->dropColumn('rental_id');
            $table->dropColumn('last_reminder_sent_at');
            $table->dropColumn('reminders_complete')->default(false);
        });
    }
};
