<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * No DB-level foreign key here on purpose: adding a constrained column to
     * an existing SQLite table forces Laravel to rebuild the whole table, which
     * is unnecessary risk for a purely informational link. Referential integrity
     * for this column is enforced at the application level (ImportBatch/DataPoint
     * Eloquent relations) instead.
     */
    public function up(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->unsignedBigInteger('import_batch_id')->nullable()->after('id');
            $table->index('import_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->dropIndex(['import_batch_id']);
            $table->dropColumn('import_batch_id');
        });
    }
};
