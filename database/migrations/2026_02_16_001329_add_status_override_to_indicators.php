<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indicators', function (Blueprint $table) {
            $table->boolean('status_override')->default(false)->after('status_id');
            $table->foreignId('calculated_status_id')->nullable()->after('status_override')
                  ->constrained('indicator_statuses')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('indicators', function (Blueprint $table) {
            $table->dropForeign(['calculated_status_id']);
            $table->dropColumn(['status_override', 'calculated_status_id']);
        });
    }
};
