<?php

namespace Database\Seeders;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use App\Scrapers\ScraperFactory;
use App\Services\PriceChangeService;
use Illuminate\Database\Seeder;
use Exception;

class RealOilPriceSeeder extends Seeder
{
    /**
     * Run the database seeds - Fetch real prices from providers
     */
    public function run(): void
    {
        $priceChangeService = new PriceChangeService();
        $providers = OilProvider::all();
        $today = today()->startOfDay();

        foreach ($providers as $provider) {
            try {
                echo "Fetching prices from {$provider->name}...\n";
                
                // Create scraper for this provider
                $scraper = ScraperFactory::create($provider->slug);
                
                // Fetch prices
                $prices = $scraper->fetch();
                
                if (empty($prices)) {
                    echo "  ⚠️  No prices found for {$provider->name}\n";
                    continue;
                }
                
                // Store each price
                foreach ($prices as $priceData) {
                    try {
                        // Find oil type
                        $oilType = OilType::where('name', $priceData['type'])->first();
                        
                        if (!$oilType) {
                            echo "  ⚠️  Oil type not found: {$priceData['type']}\n";
                            continue;
                        }
                        
                        // Calculate price change
                        $changeData = $priceChangeService->calculateChange(
                            $provider->id,
                            $oilType->id,
                            (float) $priceData['price'],
                            $today
                        );
                        
                        // Store price
                        PriceLog::updateOrCreate(
                            [
                                'provider_id' => $provider->id,
                                'type_id' => $oilType->id,
                                'effective_date' => $today,
                            ],
                            [
                                'price' => (float) $priceData['price'],
                                'price_change' => $changeData['change'],
                                'status' => $changeData['status'],
                            ]
                        );
                        
                        echo "  ✅ {$oilType->name}: ฿{$priceData['price']}\n";
                        
                    } catch (Exception $e) {
                        echo "  ❌ Error storing price: {$e->getMessage()}\n";
                    }
                }
                
            } catch (Exception $e) {
                echo "  ❌ Error fetching from {$provider->name}: {$e->getMessage()}\n";
            }
        }
        
        echo "\n✅ Real oil price seeding completed!\n";
    }
}
