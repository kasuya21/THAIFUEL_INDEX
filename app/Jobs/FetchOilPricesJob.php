<?php

namespace App\Jobs;

use App\Models\ErrorLog;
use App\Models\OilProvider;
use App\Models\PriceLog;
use App\Scrapers\ScraperFactory;
use App\Services\PriceChangeService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

/**
 * Job for fetching oil prices from all providers
 * 
 * Runs hourly via Task Scheduler
 * Fetches prices from all providers and stores in database
 * Implements retry logic: failed fetch → log error → retry in 15 minutes (max 3 retries)
 */
class FetchOilPricesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private PriceChangeService $priceChangeService;
    private int $maxRetries = 3;

    public function __construct()
    {
        $this->priceChangeService = new PriceChangeService();
    }

    /**
     * Execute the job
     * 
     * @return void
     */
    public function handle(): void
    {
        $providers = OilProvider::all();
        $today = today()->toDateString();

        foreach ($providers as $provider) {
            try {
                // Create scraper for this provider
                $scraper = ScraperFactory::create($provider->slug);

                // Fetch prices (5-minute timeout)
                $prices = $scraper->fetch();

                // Store each price
                foreach ($prices as $priceData) {
                    $this->storePrice($provider->id, $priceData, $today);
                }

                // Update cache after successful fetch
                $this->updateCache();

            } catch (Exception $e) {
                // Log error
                $this->logError($provider, $e);

                // Schedule retry in 15 minutes if not exceeded max retries
                if ($this->attempts() < $this->maxRetries) {
                    $this->release(900); // 15 minutes
                }
            }
        }
    }

    /**
     * Store price in database with calculated change
     * 
     * @param int $provider_id Provider ID
     * @param array $priceData Price data ['type' => 'Gasohol 95', 'price' => 35.50]
     * @param string $today Today's date (YYYY-MM-DD)
     * @return void
     */
    private function storePrice(int $provider_id, array $priceData, string $today): void
    {
        // Find oil type by name
        $oilType = \App\Models\OilType::where('name', $priceData['type'])->first();

        if (!$oilType) {
            throw new Exception("Oil type not found: {$priceData['type']}");
        }

        // Calculate price change
        $changeData = $this->priceChangeService->calculateChange(
            $provider_id,
            $oilType->id,
            (float) $priceData['price'],
            $today
        );

        // Store price in database
        PriceLog::updateOrCreate(
            [
                'provider_id' => $provider_id,
                'type_id' => $oilType->id,
                'effective_date' => $today,
            ],
            [
                'price' => (float) $priceData['price'],
                'price_change' => $changeData['change'],
                'status' => $changeData['status'],
            ]
        );
    }

    /**
     * Update cache after price storage
     * 
     * @return void
     */
    private function updateCache(): void
    {
        // Invalidate current prices cache
        Cache::forget('prices:current');

        // Refresh cache with new prices
        $prices = PriceLog::with(['provider', 'type'])
            ->where('effective_date', today())
            ->get()
            ->map(function (PriceLog $priceLog) {
                return [
                    'id' => $priceLog->id,
                    'provider' => $priceLog->provider->name,
                    'provider_id' => $priceLog->provider_id,
                    'type' => $priceLog->type->name,
                    'type_id' => $priceLog->type_id,
                    'price' => (float) $priceLog->price,
                    'change' => $priceLog->price_change !== null ? (float) $priceLog->price_change : null,
                    'status' => $priceLog->status,
                    'effective_date' => $priceLog->effective_date->toDateString(),
                ];
            })
            ->values()
            ->all();

        Cache::put('prices:current', $prices, 3600); // 1-hour TTL
    }

    /**
     * Log error for failed scrape
     * 
     * @param OilProvider $provider Provider that failed
     * @param Exception $exception Exception that occurred
     * @return void
     */
    private function logError(OilProvider $provider, Exception $exception): void
    {
        ErrorLog::create([
            'error_type' => class_basename($exception),
            'message' => $exception->getMessage(),
            'stack_trace' => $exception->getTraceAsString(),
            'context' => json_encode([
                'provider' => $provider->name,
                'provider_id' => $provider->id,
                'job' => 'FetchOilPricesJob',
                'attempt' => $this->attempts(),
            ]),
            'severity' => $this->attempts() >= $this->maxRetries ? 'critical' : 'warning',
        ]);
    }
}
