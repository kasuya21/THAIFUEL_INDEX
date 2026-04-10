<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OilProviderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('oil_providers')->truncate();
        
        DB::table('oil_providers')->insert([
            ['name' => 'PTT', 'slug' => 'ptt', 'logo_url' => '/images/logos/ptt.svg', 'website_url' => 'https://www.pttplc.com', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bangchak', 'slug' => 'bangchak', 'logo_url' => '/images/logos/bangchak.svg', 'website_url' => 'https://www.bangchak.co.th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Shell', 'slug' => 'shell', 'logo_url' => '/images/logos/shell.svg', 'website_url' => 'https://www.shell.co.th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Caltex', 'slug' => 'caltex', 'logo_url' => '/images/logos/esso.svg', 'website_url' => 'https://www.caltex.com/th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'IRPC', 'slug' => 'irpc', 'logo_url' => '/images/logos/irpc.svg', 'website_url' => 'https://www.irpc.co.th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PT', 'slug' => 'pt', 'logo_url' => '/images/logos/pt.svg', 'website_url' => 'https://www.pt.co.th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Susco', 'slug' => 'susco', 'logo_url' => '/images/logos/susco.svg', 'website_url' => 'https://www.susco.co.th', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pure', 'slug' => 'pure', 'logo_url' => '/images/logos/pure.svg', 'website_url' => 'https://www.pure.co.th', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
