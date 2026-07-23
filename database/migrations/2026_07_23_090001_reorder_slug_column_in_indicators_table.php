<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * SQLite can only append columns via ALTER TABLE, so the earlier
     * add-slug migration put it at the end. Rebuild the table so slug
     * sits right after title, per SQLite's documented table-rebuild
     * recipe (foreign keys off, outside any transaction).
     */
    public $withinTransaction = false;

    public function up(): void
    {
        DB::statement('PRAGMA foreign_keys=OFF');

        DB::transaction(function () {
            Schema::create('indicators_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sdg_id')->constrained('sdgs')->cascadeOnDelete();
                $table->string('code')->unique()->comment('Indicator code e.g., 1.1.1');
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('unit')->nullable()->comment('Unit of measurement');
                $table->foreignId('category_id')->nullable()->constrained('indicator_categories')->nullOnDelete();
                $table->foreignId('status_id')->nullable()->constrained('indicator_statuses')->nullOnDelete();
                $table->decimal('target_value', 15, 2)->nullable()->comment('Target value to achieve');
                $table->integer('target_year')->nullable()->comment('Year to achieve target');
                $table->boolean('status_override')->default(false);
                $table->foreignId('calculated_status_id')->nullable()->constrained('indicator_statuses')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });

            DB::statement('
                INSERT INTO indicators_new (
                    id, sdg_id, code, title, slug, description, unit, category_id, status_id,
                    target_value, target_year, status_override, calculated_status_id,
                    created_at, updated_at, deleted_at
                )
                SELECT
                    id, sdg_id, code, title, slug, description, unit, category_id, status_id,
                    target_value, target_year, status_override, calculated_status_id,
                    created_at, updated_at, deleted_at
                FROM indicators
            ');

            Schema::drop('indicators');
            Schema::rename('indicators_new', 'indicators');
        });

        $this->assertNoForeignKeyViolations();

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        // Column order is cosmetic; nothing to reverse.
    }

    private function assertNoForeignKeyViolations(): void
    {
        $violations = DB::select('PRAGMA foreign_key_check');

        if (!empty($violations)) {
            throw new \RuntimeException('Foreign key violations detected while rebuilding indicators table.');
        }
    }
};
