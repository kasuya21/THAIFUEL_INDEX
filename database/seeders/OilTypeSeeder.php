<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OilTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('oil_types')->truncate();
        
        DB::table('oil_types')->insert([
            ['name' => 'Gasohol 95', 'slug' => 'gasohol-95', 'description' => 'Gasohol 95 - 95 octane fuel', 'display_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gasohol 95 Premium', 'slug' => 'gasohol-95-premium', 'description' => 'Premium Gasohol 95', 'display_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Benzine 95', 'slug' => 'benzine-95', 'description' => 'Pure Benzine 95 - no ethanol', 'display_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gasohol 91', 'slug' => 'gasohol-91', 'description' => 'Gasohol 91 - 91 octane fuel', 'display_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'E20', 'slug' => 'e20', 'description' => 'E20 - 20% ethanol blend', 'display_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'E85', 'slug' => 'e85', 'description' => 'E85 - 85% ethanol blend', 'display_order' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Diesel B7', 'slug' => 'diesel-b7', 'description' => 'Diesel B7 - 7% biodiesel blend', 'display_order' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Diesel B7 Premium', 'slug' => 'diesel-b7-premium', 'description' => 'Premium Diesel B7', 'display_order' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
