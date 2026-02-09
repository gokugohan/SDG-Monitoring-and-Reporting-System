<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('Municipality_Boundaries.geojson');

        if (!file_exists($path)) {
            $path = base_path('Municipality_Boundaries.geojson'); // Fallback
        }

        if (!file_exists($path)) {
            $this->command->error("GeoJSON file not found at: {$path}");
            return;
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (!$data || !isset($data['features'])) {
            $this->command->error("Invalid GeoJSON format.");
            return;
        }

        foreach ($data['features'] as $feature) {
            $props = $feature['properties'];

            \App\Models\Municipality::updateOrCreate(
                ['code' => $props['CODE']],
                [
                    'name' => $props['NAME_1'] ?? $props['DISTR_NAME'],
                    'type' => $props['TYPE_1'] ?? 'Municipality',
                    'area' => $props['Area'] ?? $props['Shape_Area'] ?? null,
                ]
            );
        }

        $this->command->info("Seeded " . count($data['features']) . " municipalities.");
    }
}
