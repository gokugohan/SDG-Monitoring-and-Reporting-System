<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = [
            [
                'name' => 'National Statistics Directorate',
                'type' => 'Government',
                'contact_info' => 'Central statistics office responsible for national data collection',
                'email' => 'info@statistics.gov.tl',
                'phone' => '+670 1234 5678',
                'website' => null,
            ],
            [
                'name' => 'Ministry of Health',
                'type' => 'Government',
                'contact_info' => 'Health sector data and indicators',
                'email' => 'info@health.gov.tl',
                'phone' => '+670 2345 6789',
                'website' => null,
            ],
            [
                'name' => 'Ministry of Education',
                'type' => 'Government',
                'contact_info' => 'Education sector data and indicators',
                'email' => 'info@education.gov.tl',
                'phone' => '+670 3456 7890',
                'website' => null,
            ],
            [
                'name' => 'Ministry of Agriculture and Fisheries',
                'type' => 'Government',
                'contact_info' => 'Agricultural and food security data',
                'email' => 'info@agriculture.gov.tl',
                'phone' => '+670 4567 8901',
                'website' => null,
            ],
            [
                'name' => 'United Nations Development Programme (UNDP)',
                'type' => 'International',
                'contact_info' => 'International development partner',
                'email' => 'registry.tp@undp.org',
                'phone' => '+670 5678 9012',
                'website' => 'https://www.undp.org',
            ],
            [
                'name' => 'World Bank',
                'type' => 'International',
                'contact_info' => 'International financial institution',
                'email' => 'info@worldbank.org',
                'phone' => '+670 6789 0123',
                'website' => 'https://www.worldbank.org',
            ],
        ];

        foreach ($organizations as $organization) {
            Organization::create($organization);
        }
    }
}
