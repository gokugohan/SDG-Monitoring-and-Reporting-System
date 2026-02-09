<?php

namespace Database\Seeders;

use App\Models\IndicatorStatus;
use Illuminate\Database\Seeder;

class IndicatorStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'Achieved',
                'color_code' => '#10b981', // Green
                'description' => 'Target has been met or exceeded',
            ],
            [
                'name' => 'On Track',
                'color_code' => '#3b82f6', // Blue
                'description' => 'Progress is on track to meet the target',
            ],
            [
                'name' => 'Needs Attention',
                'color_code' => '#f59e0b', // Yellow/Amber
                'description' => 'Progress is slower than expected, attention required',
            ],
            [
                'name' => 'At Risk',
                'color_code' => '#ef4444', // Red
                'description' => 'Unlikely to meet target without significant intervention',
            ],
            [
                'name' => 'No Data',
                'color_code' => '#6b7280', // Gray
                'description' => 'Insufficient data to assess progress',
            ],
        ];

        foreach ($statuses as $status) {
            IndicatorStatus::create($status);
        }
    }
}
