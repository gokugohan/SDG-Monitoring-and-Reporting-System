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
        Schema::create('data_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicator_id')->constrained('indicators')->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->integer('year');
            $table->decimal('value', 15, 2);
            $table->string('unit')->nullable()->comment('Override indicator unit if needed');
            $table->text('notes')->nullable();
            $table->string('source_document')->nullable()->comment('Reference document or link');
            $table->timestamps();
            $table->softDeletes();

            // Prevent duplicate data points for same indicator, organization, and year
            $table->unique(['indicator_id', 'organization_id', 'year'], 'unique_data_point');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_points');
    }
};
