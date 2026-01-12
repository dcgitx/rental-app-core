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
            $table->integer('images_count')->default(0)->after('status');
            $table->timestamp('auto_reviewed_at')->nullable()->after('updated_at');
            $table->timestamp('admin_reviewed_at')->nullable()->after('auto_reviewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rental_items', function (Blueprint $table) {
            $table->dropColumn('images_count');
            $table->dropColumn('auto_reviewed_at');
            $table->dropColumn('admin_reviewed_at');
        });
    }
};
