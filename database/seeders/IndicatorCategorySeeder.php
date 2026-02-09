<?php

namespace Database\Seeders;

use App\Models\IndicatorCategory;
use Illuminate\Database\Seeder;

class IndicatorCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Economic',
                'description' => 'Indicators related to economic development and growth',
            ],
            [
                'name' => 'Social',
                'description' => 'Indicators related to social development, health, and education',
            ],
            [
                'name' => 'Environmental',
                'description' => 'Indicators related to environmental sustainability and climate',
            ],
            [
                'name' => 'Governance',
                'description' => 'Indicators related to governance, institutions, and rule of law',
            ],
        ];

        foreach ($categories as $category) {
            IndicatorCategory::create($category);
        }
    }
}
