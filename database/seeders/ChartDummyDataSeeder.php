<?php

namespace Database\Seeders;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ChartDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        PriceLog::truncate();
        
        $providers = OilProvider::all();
        $types = OilType::all();
        
        // Let's use more realistic current prices as baselines
        $basePrices = [
            'Gasohol 95' => 37.55,
            'Gasohol 91' => 36.08,
            'E20' => 35.44,
            'Diesel B7' => 32.94,
        ];
        
        $today = Carbon::today();
        
        // Generate history for the last 40 days
        for ($i = 40; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            
            // Randomly fluctuate prices slightly (between -0.50 to +0.50) every 3 days
            if ($i % 3 === 0) {
                foreach ($basePrices as $type => &$price) {
                    $change = (rand(-10, 10) / 100) * 5; // e.g. -0.50 to +0.50
                    $price += $change;
                }
            }
            
            foreach ($providers as $provider) {
                foreach ($types as $type) {
                    if (!isset($basePrices[$type->name])) {
                        continue;
                    }
                    
                    // Slightly offset prices for different providers
                    $providerOffset = match($provider->slug) {
                        'bangchak' => -0.05,
                        'shell' => +0.10,
                        'esso' => -0.10,
                        default => 0,
                    };

                    $finalPrice = round($basePrices[$type->name] + $providerOffset, 2);
                    
                    PriceLog::updateOrCreate(
                        [
                            'provider_id' => $provider->id,
                            'type_id' => $type->id,
                            'effective_date' => $date->toDateString(),
                        ],
                        [
                            'price' => $finalPrice,
                            'price_change' => 0,
                            'status' => 'INITIAL',
                        ]
                    );
                }
            }
        }
        
        echo "✅ Generated 40 days of historical data for charts!\n";
    }
}
