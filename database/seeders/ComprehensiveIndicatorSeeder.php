<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sdg;
use App\Models\Indicator;
use App\Models\IndicatorCategory;
use App\Models\IndicatorStatus;
use App\Models\Organization;

class ComprehensiveIndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds - Complete Timor-Leste SDG Index Indicators
     */
    public function run(): void
    {
        $categories = IndicatorCategory::all()->keyBy('name');
        $statuses = IndicatorStatus::all()->keyBy('name');
        $sdgs = Sdg::all()->keyBy('number');
        $organizations = Organization::all();

        // SDG 1: No Poverty (2 indicators)
        $this->seedSDG1($sdgs[1], $categories, $statuses, $organizations);

        // SDG 2: Zero Hunger (9 indicators)
        $this->seedSDG2($sdgs[2], $categories, $statuses, $organizations);

        // SDG 3: Good Health and Well-being (14 indicators)
        $this->seedSDG3($sdgs[3], $categories, $statuses, $organizations);

        // SDG 4: Quality Education (4 indicators)
        $this->seedSDG4($sdgs[4], $categories, $statuses, $organizations);

        // SDG 5: Gender Equality (4 indicators)
        $this->seedSDG5($sdgs[5], $categories, $statuses, $organizations);

        // SDG 6: Clean Water and Sanitation (5 indicators)
        $this->seedSDG6($sdgs[6], $categories, $statuses, $organizations);

        // SDG 7: Affordable and Clean Energy (4 indicators)
        $this->seedSDG7($sdgs[7], $categories, $statuses, $organizations);

        // SDG 8: Decent Work and Economic Growth (7 indicators)
        $this->seedSDG8($sdgs[8], $categories, $statuses, $organizations);

        // SDG 9: Industry, Innovation and Infrastructure (8 indicators)
        $this->seedSDG9($sdgs[9], $categories, $statuses, $organizations);

        // SDG 10: Reduced Inequalities (2 indicators)
        $this->seedSDG10($sdgs[10], $categories, $statuses, $organizations);

        // SDG 11: Sustainable Cities and Communities (4 indicators)
        $this->seedSDG11($sdgs[11], $categories, $statuses, $organizations);

        // SDG 12: Responsible Consumption and Production (7 indicators)
        $this->seedSDG12($sdgs[12], $categories, $statuses, $organizations);

        // SDG 13: Climate Action (3 indicators)
        $this->seedSDG13($sdgs[13], $categories, $statuses, $organizations);

        // SDG 14: Life Below Water (6 indicators)
        $this->seedSDG14($sdgs[14], $categories, $statuses, $organizations);

        // SDG 15: Life on Land (5 indicators)
        $this->seedSDG15($sdgs[15], $categories, $statuses, $organizations);

        // SDG 16: Peace, Justice and Strong Institutions (11 indicators)
        $this->seedSDG16($sdgs[16], $categories, $statuses, $organizations);

        // SDG 17: Partnerships for the Goals (7 indicators)
        $this->seedSDG17($sdgs[17], $categories, $statuses, $organizations);
    }

    private function seedSDG1($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG1.1',
                'title' => 'Poverty headcount ratio at $2.15/day',
                'description' => 'Percentage of population living below $2.15/day (2017 PPP)',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG1.2',
                'title' => 'Poverty headcount ratio at $3.65/day',
                'description' => 'Percentage of population living below $3.65/day (2017 PPP)',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Economic'], $statuses['On Track'], $organizations);
    }

    private function seedSDG2($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG2.1',
                'title' => 'Prevalence of undernourishment',
                'description' => 'Percentage of population that is undernourished',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.2',
                'title' => 'Prevalence of stunting in children under 5 years of age',
                'description' => 'Percentage of children under 5 with stunting',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.3',
                'title' => 'Prevalence of wasting in children under 5 years of age',
                'description' => 'Percentage of children under 5 with wasting',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.4',
                'title' => 'Minimum dietary diversity among children aged 6-23 months',
                'description' => 'Percentage of children 6-23 months with minimum dietary diversity',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.5',
                'title' => 'Prevalence of obesity, BMI ≥ 30',
                'description' => 'Percentage of adult population with BMI ≥ 30',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.6',
                'title' => 'Human Trophic Level',
                'description' => 'Measure of diet composition (1=vegan, 2.5=omnivore)',
                'unit' => 'index',
                'target_value' => 2.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.7',
                'title' => 'Cereal yield',
                'description' => 'Cereal yield in tonnes per hectare',
                'unit' => 't/ha',
                'target_value' => 5.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.8',
                'title' => 'Sustainable Nitrogen Management Index',
                'description' => 'Index of nitrogen use efficiency (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG2.9',
                'title' => 'Exports of hazardous pesticides',
                'description' => 'Tonnes of hazardous pesticides exported per million population',
                'unit' => 't/million',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG3($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG3.1',
                'title' => 'Maternal mortality ratio',
                'description' => 'Maternal deaths per 100,000 live births',
                'unit' => 'per 100k',
                'target_value' => 70.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.2',
                'title' => 'Neonatal mortality rate',
                'description' => 'Deaths per 1,000 live births',
                'unit' => 'per 1k',
                'target_value' => 12.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.3',
                'title' => 'Mortality rate, under-5',
                'description' => 'Deaths per 1,000 live births',
                'unit' => 'per 1k',
                'target_value' => 25.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.4',
                'title' => 'Incidence of tuberculosis',
                'description' => 'New cases per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.5',
                'title' => 'New HIV infections',
                'description' => 'New infections per 1,000 uninfected population',
                'unit' => 'per 1k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.6',
                'title' => 'Age-standardized death rate due to NCDs',
                'description' => 'Deaths from CVD, cancer, diabetes, CRD in adults 30-70',
                'unit' => 'per 100k',
                'target_value' => 10.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.7',
                'title' => 'Death rate attributable to air pollution',
                'description' => 'Age-standardized death rate from household and ambient air pollution',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.8',
                'title' => 'Traffic deaths',
                'description' => 'Road traffic deaths per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.9',
                'title' => 'Life expectancy at birth',
                'description' => 'Average life expectancy in years',
                'unit' => 'years',
                'target_value' => 80.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.10',
                'title' => 'Adolescent fertility rate',
                'description' => 'Births per 1,000 women aged 15-19',
                'unit' => 'per 1k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.11',
                'title' => 'Births attended by skilled health personnel',
                'description' => 'Percentage of births attended by skilled health staff',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.12',
                'title' => 'Surviving infants who received 2 WHO-recommended vaccines',
                'description' => 'Percentage of surviving infants vaccinated',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.13',
                'title' => 'Universal health coverage (UHC) index',
                'description' => 'Index of service coverage (0-100)',
                'unit' => 'index',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG3.14',
                'title' => 'Subjective well-being',
                'description' => 'Average life satisfaction score (0-10)',
                'unit' => 'score',
                'target_value' => 8.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG4($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG4.1',
                'title' => 'Participation rate in pre-primary organized learning',
                'description' => 'Percentage of children in pre-primary education',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG4.2',
                'title' => 'Net primary enrollment rate',
                'description' => 'Percentage of primary school age children enrolled',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG4.3',
                'title' => 'Lower secondary completion rate',
                'description' => 'Percentage completing lower secondary education',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG4.4',
                'title' => 'Literacy rate',
                'description' => 'Percentage of population aged 15+ who can read and write',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG5($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG5.1',
                'title' => 'Demand for family planning satisfied by modern methods',
                'description' => 'Percentage of demand satisfied with modern contraception',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG5.2',
                'title' => 'Ratio of female-to-male mean years of education',
                'description' => 'Ratio of average years of education (female/male)',
                'unit' => 'ratio',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG5.3',
                'title' => 'Ratio of female-to-male labor force participation rate',
                'description' => 'Ratio of labor force participation (female/male)',
                'unit' => 'ratio',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG5.4',
                'title' => 'Seats held by women in national parliament',
                'description' => 'Percentage of parliamentary seats held by women',
                'unit' => '%',
                'target_value' => 50.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG6($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG6.1',
                'title' => 'Population using at least basic drinking water services',
                'description' => 'Percentage with access to basic drinking water',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG6.2',
                'title' => 'Population using at least basic sanitation services',
                'description' => 'Percentage with access to basic sanitation',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG6.3',
                'title' => 'Freshwater withdrawal',
                'description' => 'Freshwater withdrawal as % of available resources',
                'unit' => '%',
                'target_value' => 25.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG6.4',
                'title' => 'Anthropogenic wastewater that receives treatment',
                'description' => 'Percentage of wastewater treated',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG6.5',
                'title' => 'Scarce water consumption embodied in imports',
                'description' => 'Cubic meters per capita',
                'unit' => 'm³/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG7($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG7.1',
                'title' => 'Population with access to electricity',
                'description' => 'Percentage with electricity access',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG7.2',
                'title' => 'Population with access to clean fuels for cooking',
                'description' => 'Percentage with clean cooking fuels and technology',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG7.3',
                'title' => 'CO₂ emissions from fuel combustion per electricity output',
                'description' => 'Grams of CO₂ per kilowatt-hour',
                'unit' => 'gCO₂/kWh',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG7.4',
                'title' => 'Renewable energy share in total final energy consumption',
                'description' => 'Percentage of energy from renewable sources',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG8($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG8.1',
                'title' => 'Adjusted GDP growth index',
                'description' => 'GDP growth adjusted for environmental and social factors',
                'unit' => 'index',
                'target_value' => 5.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.2',
                'title' => 'Victims of modern slavery',
                'description' => 'Per 1,000 population',
                'unit' => 'per 1k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.3',
                'title' => 'Adults with account at financial institution',
                'description' => 'Percentage with bank account or mobile money',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.4',
                'title' => 'Unemployment rate',
                'description' => 'Percentage of labor force unemployed',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.5',
                'title' => 'Fundamental labor rights effectively guaranteed',
                'description' => 'Index of labor rights protection (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.6',
                'title' => 'Fatal work-related accidents embodied in imports',
                'description' => 'Deaths per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG8.7',
                'title' => 'Victims of modern slavery embodied in imports',
                'description' => 'Per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Economic'], $statuses['On Track'], $organizations);
    }

    private function seedSDG9($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG9.1',
                'title' => 'Rural population with access to all-season roads',
                'description' => 'Percentage of rural population with road access',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.2',
                'title' => 'Population using the internet',
                'description' => 'Percentage with internet access',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.3',
                'title' => 'Mobile broadband subscriptions',
                'description' => 'Per 100 population',
                'unit' => 'per 100',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.4',
                'title' => 'Logistics Performance Index: Infrastructure Score',
                'description' => 'Quality of infrastructure (1-5)',
                'unit' => 'score',
                'target_value' => 5.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.5',
                'title' => 'University ranking score',
                'description' => 'Average score of top 3 universities',
                'unit' => 'score',
                'target_value' => 50.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.6',
                'title' => 'Articles published in academic journals',
                'description' => 'Per 1,000 population',
                'unit' => 'per 1k',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.7',
                'title' => 'Expenditure on research and development',
                'description' => 'Percentage of GDP',
                'unit' => '% GDP',
                'target_value' => 2.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG9.8',
                'title' => 'Total patent applications',
                'description' => 'Per million population',
                'unit' => 'per million',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Economic'], $statuses['On Track'], $organizations);
    }

    private function seedSDG10($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG10.1',
                'title' => 'Gini coefficient',
                'description' => 'Measure of income inequality (0-100)',
                'unit' => 'index',
                'target_value' => 20.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG10.2',
                'title' => 'Palma ratio',
                'description' => 'Ratio of income share of top 10% to bottom 40%',
                'unit' => 'ratio',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG11($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG11.1',
                'title' => 'Proportion of urban population living in slums',
                'description' => 'Percentage of urban population in slums',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG11.2',
                'title' => 'Annual mean concentration of PM2.5',
                'description' => 'Micrograms per cubic meter',
                'unit' => 'µg/m³',
                'target_value' => 10.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG11.3',
                'title' => 'Access to improved water source, piped',
                'description' => 'Percentage with piped water access',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG11.4',
                'title' => 'Access to public transport in cities',
                'description' => 'Percentage with convenient public transport access',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG12($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG12.1',
                'title' => 'Municipal solid waste',
                'description' => 'Kilograms per capita per day',
                'unit' => 'kg/capita/day',
                'target_value' => 0.5,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.2',
                'title' => 'Electronic waste not recollected',
                'description' => 'Kilograms per capita',
                'unit' => 'kg/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.3',
                'title' => 'Production-based air pollution',
                'description' => 'Micrograms per cubic meter',
                'unit' => 'µg/m³',
                'target_value' => 10.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.4',
                'title' => 'Air pollution associated with imports',
                'description' => 'Micrograms per cubic meter',
                'unit' => 'µg/m³',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.5',
                'title' => 'Production-based nitrogen emissions',
                'description' => 'Kilograms per capita',
                'unit' => 'kg/capita',
                'target_value' => 10.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.6',
                'title' => 'Nitrogen emissions associated with imports',
                'description' => 'Kilograms per capita',
                'unit' => 'kg/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG12.7',
                'title' => 'Exports of plastic waste',
                'description' => 'Kilograms per capita',
                'unit' => 'kg/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG13($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG13.1',
                'title' => 'CO₂ emissions from fossil fuel combustion',
                'description' => 'Tonnes per capita',
                'unit' => 'tCO₂/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG13.2',
                'title' => 'GHG emissions embodied in imports',
                'description' => 'Tonnes of CO₂ equivalent per capita',
                'unit' => 'tCO₂e/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG13.3',
                'title' => 'CO₂ emissions embodied in fossil fuel exports',
                'description' => 'Kilograms per capita',
                'unit' => 'kg/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG14($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG14.1',
                'title' => 'Protected marine sites important to biodiversity',
                'description' => 'Mean area protected (%)',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG14.2',
                'title' => 'Ocean Health Index: Clean Waters score',
                'description' => 'Score (0-100)',
                'unit' => 'score',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG14.3',
                'title' => 'Fish caught from overexploited stocks',
                'description' => 'Percentage of catch',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG14.4',
                'title' => 'Fish caught by trawling or dredging',
                'description' => 'Percentage of catch',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG14.5',
                'title' => 'Fish caught that are discarded',
                'description' => 'Percentage of catch',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG14.6',
                'title' => 'Marine biodiversity threats embodied in imports',
                'description' => 'Per million population',
                'unit' => 'per million',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG15($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG15.1',
                'title' => 'Protected terrestrial sites important to biodiversity',
                'description' => 'Mean area protected (%)',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG15.2',
                'title' => 'Protected freshwater sites important to biodiversity',
                'description' => 'Mean area protected (%)',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG15.3',
                'title' => 'Red List Index of species survival',
                'description' => 'Index (0-1, 1=no extinctions)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG15.4',
                'title' => 'Permanent deforestation',
                'description' => 'Percentage of forest area lost per year',
                'unit' => '%/year',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG15.5',
                'title' => 'Imported deforestation',
                'description' => 'Hectares per capita',
                'unit' => 'ha/capita',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Environmental'], $statuses['On Track'], $organizations);
    }

    private function seedSDG16($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG16.1',
                'title' => 'Homicides',
                'description' => 'Per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.2',
                'title' => 'Crime is effectively controlled',
                'description' => 'Index (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.3',
                'title' => 'Unsentenced detainees',
                'description' => 'Percentage of prison population',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.4',
                'title' => 'Birth registrations with civil authority',
                'description' => 'Percentage of children under 5',
                'unit' => '%',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.5',
                'title' => 'Corruption Perceptions Index',
                'description' => 'Score (0-100, 100=no corruption)',
                'unit' => 'score',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.6',
                'title' => 'Children involved in child labor',
                'description' => 'Percentage of children aged 5-17',
                'unit' => '%',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.7',
                'title' => 'Exports of major conventional weapons',
                'description' => 'Per 100,000 population',
                'unit' => 'per 100k',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.8',
                'title' => 'Press Freedom Index',
                'description' => 'Score (0-100, 100=best)',
                'unit' => 'score',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.9',
                'title' => 'Access to and affordability of justice',
                'description' => 'Index (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.10',
                'title' => 'Timeliness of administrative proceedings',
                'description' => 'Index (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG16.11',
                'title' => 'Expropriations are lawful and adequately compensated',
                'description' => 'Index (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    private function seedSDG17($sdg, $categories, $statuses, $organizations)
    {
        $indicators = [
            [
                'code' => 'SDG17.1',
                'title' => 'Government spending on health and education',
                'description' => 'Percentage of GDP',
                'unit' => '% GDP',
                'target_value' => 15.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.2',
                'title' => 'International concessional public finance (ODA)',
                'description' => 'Percentage of GNI',
                'unit' => '% GNI',
                'target_value' => 0.7,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.3',
                'title' => 'Government revenue excluding grants',
                'description' => 'Percentage of GDP',
                'unit' => '% GDP',
                'target_value' => 20.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.4',
                'title' => 'Corporate Tax Haven Score',
                'description' => 'Score (0-100, 0=not a tax haven)',
                'unit' => 'score',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.5',
                'title' => 'Shifted profits of multinationals',
                'description' => 'Percentage of GDP',
                'unit' => '% GDP',
                'target_value' => 0.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.6',
                'title' => 'Statistical Performance Index',
                'description' => 'Score (0-100)',
                'unit' => 'score',
                'target_value' => 100.0,
                'target_year' => 2030,
            ],
            [
                'code' => 'SDG17.7',
                'title' => 'Support to UN-based multilateralism',
                'description' => 'Index (0-1)',
                'unit' => 'index',
                'target_value' => 1.0,
                'target_year' => 2030,
            ],
        ];

        $this->createIndicators($sdg, $indicators, $categories['Social'], $statuses['On Track'], $organizations);
    }

    /**
     * Helper method to create indicators
     */
    private function createIndicators($sdg, $indicators, $category, $status, $organizations)
    {
        foreach ($indicators as $indicatorData) {
            $indicator = Indicator::updateOrCreate(
                ['code' => $indicatorData['code']],
                array_merge($indicatorData, [
                    'sdg_id' => $sdg->id,
                    'category_id' => $category->id,
                    'status_id' => $status->id,
                ])
            );

            // Attach to organizations
            if ($organizations->isNotEmpty()) {
                $indicator->organizations()->syncWithoutDetaching($organizations->random(2)->pluck('id'));
            }
        }
    }
}


