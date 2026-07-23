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
            Schema::create('sdgs_new', function (Blueprint $table) {
                $table->id();
                $table->integer('number')->unique()->comment('SDG number (1-17)');
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('icon_url')->nullable();
                $table->string('color_code', 7)->nullable()->comment('Hex color code');
                $table->timestamps();
            });

            DB::statement('
                INSERT INTO sdgs_new (id, number, title, slug, description, icon_url, color_code, created_at, updated_at)
                SELECT id, number, title, slug, description, icon_url, color_code, created_at, updated_at FROM sdgs
            ');

            Schema::drop('sdgs');
            Schema::rename('sdgs_new', 'sdgs');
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
            throw new \RuntimeException('Foreign key violations detected while rebuilding sdgs table.');
        }
    }
};
