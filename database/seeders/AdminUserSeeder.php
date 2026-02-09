<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@sdg.gov.tl',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'organization_id' => null,
        ]);

        // Create contributor user
        User::create([
            'name' => 'Data Contributor',
            'email' => 'contributor@sdg.gov.tl',
            'password' => Hash::make('password'),
            'role' => 'contributor',
            'organization_id' => 1, // National Statistics Directorate
        ]);

        // Create viewer user
        User::create([
            'name' => 'Public Viewer',
            'email' => 'viewer@sdg.gov.tl',
            'password' => Hash::make('password'),
            'role' => 'viewer',
            'organization_id' => null,
        ]);
    }
}
