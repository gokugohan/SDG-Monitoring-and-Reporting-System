<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->string('approval_status', 20)->default('draft')->after('value');
            $table->foreignId('submitted_by')->nullable()->after('approval_status')
                  ->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable()->after('submitted_by');
            $table->foreignId('reviewed_by')->nullable()->after('submitted_at')
                  ->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('rejection_reason')->nullable()->after('reviewed_at');
        });

        // Backfill existing data points as approved
        DB::table('data_points')->whereNull('deleted_at')->update([
            'approval_status' => 'approved',
        ]);
    }

    public function down(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn([
                'approval_status', 'submitted_by', 'submitted_at',
                'reviewed_by', 'reviewed_at', 'rejection_reason',
            ]);
        });
    }
};
