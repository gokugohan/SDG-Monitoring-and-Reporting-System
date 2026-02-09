<?php

namespace Database\Seeders;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\Sdg;
use Illuminate\Database\Seeder;

class IndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample indicators for SDG 1 - No Poverty
        $sdg1 = Sdg::where('number', 1)->first();

        $indicator1_1_1 = Indicator::updateOrCreate(
            ['code' => '1.1.1'],
            [
                'sdg_id' => $sdg1->id,
                'title' => 'Proportion of population below international poverty line',
                'description' => 'Percentage of population living on less than $1.90 a day',
                'unit' => '%',
                'category_id' => 1,
                'status_id' => 3,
                'target_value' => 10,
                'target_year' => 2030,
            ]
        );

        $indicator1_1_1->organizations()->syncWithoutDetaching([1, 5]);

        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator1_1_1->id, 'year' => 2022],
            ['value' => 35.8, 'notes' => 'Continued improvement in poverty reduction']
        );

        // SDG 3 - Good Health and Well-being
        $sdg3 = Sdg::where('number', 3)->first();

        $indicator3_1_1 = Indicator::updateOrCreate(
            ['code' => '3.1.1'],
            [
                'sdg_id' => $sdg3->id,
                'title' => 'Maternal mortality ratio',
                'description' => 'Number of maternal deaths per 100,000 live births',
                'unit' => 'per 100,000',
                'category_id' => 2,
                'status_id' => 2,
                'target_value' => 70,
                'target_year' => 2030,
            ]
        );

        $indicator3_1_1->organizations()->syncWithoutDetaching([2]);

        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator3_1_1->id, 'year' => 2023],
            ['value' => 95, 'notes' => 'On track to meet 2030 target']
        );

        // SDG 4 - Quality Education
        $sdg4 = Sdg::where('number', 4)->first();

        $indicator4_1_1 = Indicator::updateOrCreate(
            ['code' => '4.1.1'],
            [
                'sdg_id' => $sdg4->id,
                'title' => 'Primary education completion rate',
                'description' => 'Percentage of children completing primary education',
                'unit' => '%',
                'category_id' => 2,
                'status_id' => 1,
                'target_value' => 100,
                'target_year' => 2030,
            ]
        );

        $indicator4_1_1->organizations()->syncWithoutDetaching([3]);

        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator4_1_1->id, 'year' => 2024],
            ['value' => 96.8, 'notes' => 'Near universal primary education completion']
        );

        // SDG 13 - Climate Action
        $sdg13 = Sdg::where('number', 13)->first();

        $indicator13_1_1 = Indicator::updateOrCreate(
            ['code' => '13.1.1'],
            [
                'sdg_id' => $sdg13->id,
                'title' => 'Number of deaths from climate-related disasters',
                'description' => 'Annual deaths attributed to climate-related disasters',
                'unit' => 'deaths',
                'category_id' => 3,
                'status_id' => 4,
                'target_value' => 10,
                'target_year' => 2030,
            ]
        );

        $indicator13_1_1->organizations()->syncWithoutDetaching([1]);

        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator13_1_1->id, 'year' => 2023],
            ['value' => 15, 'notes' => 'Climate adaptation measures being implemented']
        );

        DataPoint::create([
            'indicator_id' => $indicator13_1_1->id,
            'organization_id' => 1,
            'year' => 2020,
            'value' => 12,
            'notes' => 'Flooding and landslide incidents',
        ]);

        DataPoint::create([
            'indicator_id' => $indicator13_1_1->id,
            'organization_id' => 1,
            'year' => 2022,
            'value' => 18,
            'notes' => 'Increased extreme weather events',
        ]);

        DataPoint::create([
            'indicator_id' => $indicator13_1_1->id,
            'organization_id' => 1,
            'year' => 2023,
            'value' => 15,
            'notes' => 'Climate adaptation measures being implemented',
        ]);
        // SDG 2 - Zero Hunger
        $sdg2 = Sdg::where('number', 2)->first();
        $indicator2_1_1 = Indicator::updateOrCreate(
            ['code' => '2.1.1'],
            [
                'sdg_id' => $sdg2->id,
                'title' => 'Prevalence of undernourishment',
                'unit' => '%',
                'category_id' => 2,
                'status_id' => 3,
                'target_value' => 10,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator2_1_1->id, 'year' => 2022],
            ['value' => 14.3]
        );

        // SDG 5 - Gender Equality
        $sdg5 = Sdg::where('number', 5)->first();
        $indicator5_1_1 = Indicator::updateOrCreate(
            ['code' => '5.1.1'],
            [
                'sdg_id' => $sdg5->id,
                'title' => 'Legal frameworks for gender equality',
                'unit' => 'Score',
                'category_id' => 2,
                'status_id' => 2,
                'target_value' => 100,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator5_1_1->id, 'year' => 2022],
            ['value' => 76.5]
        );

        // SDG 6 - Clean Water
        $sdg6 = Sdg::where('number', 6)->first();
        $indicator6_1_1 = Indicator::updateOrCreate(
            ['code' => '6.1.1'],
            [
                'sdg_id' => $sdg6->id,
                'title' => 'Safely managed drinking water service',
                'unit' => '%',
                'category_id' => 3,
                'status_id' => 2,
                'target_value' => 100,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator6_1_1->id, 'year' => 2022],
            ['value' => 73.0]
        );

        // SDG 7 - Affordable and Clean Energy
        $sdg7 = Sdg::where('number', 7)->first();
        $indicator7_1_1 = Indicator::updateOrCreate(
            ['code' => '7.1.1'],
            [
                'sdg_id' => $sdg7->id,
                'title' => 'Proportion of population with access to electricity',
                'unit' => '%',
                'category_id' => 3,
                'status_id' => 1,
                'target_value' => 100,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator7_1_1->id, 'year' => 2022],
            ['value' => 99.2]
        );

        // SDG 8 - Decent Work
        $sdg8 = Sdg::where('number', 8)->first();
        $indicator8_1_1 = Indicator::updateOrCreate(
            ['code' => '8.1.1'],
            [
                'sdg_id' => $sdg8->id,
                'title' => 'Annual growth rate of real GDP per capita',
                'unit' => '%',
                'category_id' => 1,
                'status_id' => 2,
                'target_value' => 7,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator8_1_1->id, 'year' => 2022],
            ['value' => 5.4]
        );

        // SDG 9 - Industry
        $sdg9 = Sdg::where('number', 9)->first();
        $indicator9_2_1 = Indicator::updateOrCreate(
            ['code' => '9.2.1'],
            [
                'sdg_id' => $sdg9->id,
                'title' => 'Manufacturing value added as a proportion of GDP',
                'unit' => '%',
                'category_id' => 1,
                'status_id' => 3,
                'target_value' => 25,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator9_2_1->id, 'year' => 2022],
            ['value' => 16.2]
        );

        // SDG 10 - Reduced Inequalities
        $sdg10 = Sdg::where('number', 10)->first();
        $indicator10_1_1 = Indicator::updateOrCreate(
            ['code' => '10.1.1'],
            [
                'sdg_id' => $sdg10->id,
                'title' => 'Growth rates of household expenditure per capita (Bottom 40%)',
                'unit' => '%',
                'category_id' => 4,
                'status_id' => 3,
                'target_value' => 6,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator10_1_1->id, 'year' => 2022],
            ['value' => 4.1]
        );

        // SDG 11 - Sustainable Cities
        $sdg11 = Sdg::where('number', 11)->first();
        $indicator11_1_1 = Indicator::updateOrCreate(
            ['code' => '11.1.1'],
            [
                'sdg_id' => $sdg11->id,
                'title' => 'Proportion of urban population living in slums',
                'unit' => '%',
                'category_id' => 4,
                'status_id' => 3,
                'target_value' => 10,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator11_1_1->id, 'year' => 2022],
            ['value' => 15.5]
        );

        // SDG 12 - Responsible Consumption
        $sdg12 = Sdg::where('number', 12)->first();
        $indicator12_2_1 = Indicator::updateOrCreate(
            ['code' => '12.2.1'],
            [
                'sdg_id' => $sdg12->id,
                'title' => 'Material footprint per capita',
                'unit' => 'Tons',
                'category_id' => 3,
                'status_id' => 4,
                'target_value' => 5,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator12_2_1->id, 'year' => 2022],
            ['value' => 12.4]
        );

        // SDG 14 - Life Below Water
        $sdg14 = Sdg::where('number', 14)->first();
        $indicator14_1_1 = Indicator::updateOrCreate(
            ['code' => '14.1.1'],
            [
                'sdg_id' => $sdg14->id,
                'title' => 'Index of coastal eutrophication',
                'unit' => 'Score',
                'category_id' => 3,
                'status_id' => 3,
                'target_value' => 1,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator14_1_1->id, 'year' => 2022],
            ['value' => 3.2]
        );

        // SDG 15 - Life on Land
        $sdg15 = Sdg::where('number', 15)->first();
        $indicator15_1_1 = Indicator::updateOrCreate(
            ['code' => '15.1.1'],
            [
                'sdg_id' => $sdg15->id,
                'title' => 'Forest area as a proportion of total land area',
                'unit' => '%',
                'category_id' => 3,
                'status_id' => 2,
                'target_value' => 33,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator15_1_1->id, 'year' => 2022],
            ['value' => 21.7]
        );

        // SDG 16 - Peace and Justice
        $sdg16 = Sdg::where('number', 16)->first();
        $indicator16_1_1 = Indicator::updateOrCreate(
            ['code' => '16.1.1'],
            [
                'sdg_id' => $sdg16->id,
                'title' => 'Number of victims of intentional homicide per 100,000 population',
                'unit' => 'per 100,000',
                'category_id' => 2,
                'status_id' => 2,
                'target_value' => 1,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator16_1_1->id, 'year' => 2022],
            ['value' => 2.4]
        );

        // SDG 17 - Partnerships
        $sdg17 = Sdg::where('number', 17)->first();
        $indicator17_1_1 = Indicator::updateOrCreate(
            ['code' => '17.1.1'],
            [
                'sdg_id' => $sdg17->id,
                'title' => 'Total government revenue as a proportion of GDP',
                'unit' => '%',
                'category_id' => 1,
                'status_id' => 2,
                'target_value' => 25,
                'target_year' => 2030,
            ]
        );
        DataPoint::updateOrCreate(
            ['indicator_id' => $indicator17_1_1->id, 'year' => 2022],
            ['value' => 18.2]
        );
    }
}
