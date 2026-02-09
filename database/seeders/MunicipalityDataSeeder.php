<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Municipality;
use App\Models\Indicator;
use App\Models\Organization;
use App\Models\DataPoint;

class MunicipalityDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $municipalities = Municipality::all();
        $indicators = Indicator::all();
        $org = Organization::first() ?? Organization::factory()->create(['name' => 'General Directorate of Statistics']);

        if ($municipalities->isEmpty()) {
            $this->command->error("No municipalities found. Run MunicipalitySeeder first.");
            return;
        }

        if ($indicators->isEmpty()) {
            $this->command->error("No indicators found. Run IndicatorSeeder first.");
            return;
        }

        $years = [2022, 2023, 2024];

        foreach ($indicators as $indicator) {
            foreach ($municipalities as $municipality) {
                foreach ($years as $year) {
                    // Generate a semi-realistic value based on indicator target or random range
                    $baseValue = $indicator->target_value > 0 ? $indicator->target_value : 50;

                    // Add some variance based on municipality and year
                    $variance = (crc32($municipality->code . $indicator->code . $year) % 2000) / 100;
                    $value = max(0, $baseValue + ($variance - 10));

                    DataPoint::updateOrCreate(
                        [
                            'indicator_id' => $indicator->id,
                            'municipality_id' => $municipality->id,
                            'year' => $year,
                        ],
                        [
                            'organization_id' => $org->id,
                            'value' => round($value, 2),
                            'unit' => $indicator->unit,
                            'notes' => "Official monitoring data for {$municipality->name} - {$year}",
                        ]
                    );
                }
            }
        }

        $this->command->info("Seeded data points for " . $municipalities->count() . " municipalities across " . $indicators->count() . " indicators for years " . implode(', ', $years) . ".");
    }
}
