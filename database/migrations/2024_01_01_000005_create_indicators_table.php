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
        Schema::create('indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sdg_id')->constrained('sdgs')->cascadeOnDelete();
            $table->string('code')->unique()->comment('Indicator code e.g., 1.1.1');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('unit')->nullable()->comment('Unit of measurement');
            $table->foreignId('category_id')->nullable()->constrained('indicator_categories')->nullOnDelete();
            $table->foreignId('status_id')->nullable()->constrained('indicator_statuses')->nullOnDelete();
            $table->decimal('target_value', 15, 2)->nullable()->comment('Target value to achieve');
            $table->integer('target_year')->nullable()->comment('Year to achieve target');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicators');
    }
};
