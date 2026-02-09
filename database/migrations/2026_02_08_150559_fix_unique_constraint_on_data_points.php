<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->dropUnique('unique_data_point');
            $table->unique(['indicator_id', 'organization_id', 'year', 'municipality_id'], 'unique_data_point_municipality');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_points', function (Blueprint $table) {
            $table->dropUnique('unique_data_point_municipality');
            $table->unique(['indicator_id', 'organization_id', 'year'], 'unique_data_point');
        });
    }
};
