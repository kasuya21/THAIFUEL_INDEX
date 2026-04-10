<?php

namespace App\Console\Commands;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use App\Scrapers\ScraperFactory;
use App\Constants\CacheKeys;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;

#[Signature('app:scrape-prices')]
#[Description('Scrape oil prices from all providers')]
class ScrapePrices extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting price scraping...');

        $providers = OilProvider::all();
        $types = OilType::all()->keyBy('name');
        $effectiveDate = Carbon::today();

        foreach ($providers as $provider) {
            $this->info("Scraping for: {$provider->name}");

            try {
                $scraper = ScraperFactory::create($provider->slug);
                $prices = $scraper->fetch();

                if (empty($prices)) {
                    $this->warn("No prices fetched for {$provider->name}");
                    continue;
                }

                foreach ($prices as $entry) {
                    $typeName = $entry['type'];
                    $currentPrice = $entry['price'];

                    if (!$types->has($typeName)) {
                        $this->warn("Unknown fuel type: {$typeName}");
                        continue;
                    }

                    $type = $types->get($typeName);

                    // Get previous price for change calculation
                    $previousLog = PriceLog::where('provider_id', $provider->id)
                        ->where('type_id', $type->id)
                        ->where('effective_date', '<', $effectiveDate)
                        ->orderBy('effective_date', 'desc')
                        ->first();

                    $change = null;
                    $status = 'STABLE';

                    if ($previousLog) {
                        $change = $currentPrice - $previousLog->price;
                        if ($change > 0) $status = 'UP';
                        elseif ($change < 0) $status = 'DOWN';
                    }

                    // Update or create today's record
                    PriceLog::updateOrCreate(
                        [
                            'provider_id' => $provider->id,
                            'type_id' => $type->id,
                            'effective_date' => $effectiveDate,
                        ],
                        [
                            'price' => $currentPrice,
                            'price_change' => $change,
                            'status' => $status,
                        ]
                    );
                }

                $this->info("Successfully updated prices for {$provider->name}");

            } catch (\Exception $e) {
                $this->error("Failed to scrape {$provider->name}: " . $e->getMessage());
            }
        }

        // Clear dashboard cache
        Cache::forget(CacheKeys::PRICES_CURRENT);
        $this->info('Cache cleared and dashboard updated.');

        $this->info('Scraping completed.');
    }
}
