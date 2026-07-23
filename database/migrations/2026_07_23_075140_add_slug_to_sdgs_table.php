<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sdgs', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        $this->backfillSlugs();

        Schema::table('sdgs', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sdgs', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }

    private function backfillSlugs(): void
    {
        $existing = [];

        DB::table('sdgs')->orderBy('id')->get(['id', 'title'])->each(function ($sdg) use (&$existing) {
            $base = Str::slug($sdg->title);
            $slug = $base;
            $suffix = 2;

            while (in_array($slug, $existing, true)) {
                $slug = "{$base}-{$suffix}";
                $suffix++;
            }

            $existing[] = $slug;

            DB::table('sdgs')->where('id', $sdg->id)->update(['slug' => $slug]);
        });
    }
};
