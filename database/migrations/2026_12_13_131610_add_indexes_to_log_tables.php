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
        Schema::table('log_stoks', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_log_stoks_status_created');
            $table->index('updated_at', 'idx_log_stoks_updated');
        });

        Schema::table('log_retails', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_log_retails_status_created');
            $table->index('updated_at', 'idx_log_retails_updated');
        });

        Schema::table('log_keuangans', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_log_keuangans_status_created');
            $table->index('updated_at', 'idx_log_keuangans_updated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('log_stoks', function (Blueprint $table) {
            $table->dropIndex('idx_log_stoks_status_created');
            $table->dropIndex('idx_log_stoks_updated');
        });

        Schema::table('log_retails', function (Blueprint $table) {
            $table->dropIndex('idx_log_retails_status_created');
            $table->dropIndex('idx_log_retails_updated');
        });

        Schema::table('log_keuangans', function (Blueprint $table) {
            $table->dropIndex('idx_log_keuangans_status_created');
            $table->dropIndex('idx_log_keuangans_updated');
        });
    }
};
