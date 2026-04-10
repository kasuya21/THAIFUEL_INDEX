<?php

namespace App\Http\Controllers;

use App\Constants\CacheKeys;
use App\Models\PriceLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PriceController extends Controller
{
    /**
     * Get all current prices with caching
     * 
     * Returns cached data from Redis if available (1-hour TTL)
     * If cache miss, queries database and updates cache
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Try to get from cache first
        $prices = Cache::get(CacheKeys::PRICES_CURRENT);
        
        if ($prices !== null) {
            return response()->json($prices);
        }
        
        // Determine the date to fetch. Start with today.
        $targetDate = today();
        
        // Check if we have any data for today
        $hasTodayData = PriceLog::where('effective_date', $targetDate)->exists();
        
        // If no data for today, find the most recent date with data
        if (!$hasTodayData) {
            $latestDate = PriceLog::max('effective_date');
            if ($latestDate) {
                // Pre-fetch as date string to avoid timezone issues with Carbon
                $targetDate = \Illuminate\Support\Carbon::parse($latestDate)->startOfDay();
            }
        }

        // Fetch prices for the target date
        $prices = PriceLog::with(['provider', 'type'])
            ->where('effective_date', $targetDate)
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
        
        // Update cache with 1-hour TTL
        if (!empty($prices)) {
            Cache::put(CacheKeys::PRICES_CURRENT, $prices, CacheKeys::PRICES_TTL);
        }
        
        return response()->json($prices);
    }

    /**
     * Get specific price for provider and type combination
     * 
     * Returns cached data from Redis if available (1-hour TTL)
     * Returns 404 if provider or type not found
     * 
     * @param string $provider Provider slug
     * @param string $type Oil type slug
     * @return JsonResponse
     */
    public function show(string $provider, string $type): JsonResponse
    {
        // Generate cache key
        $cacheKey = "prices:{$provider}:{$type}";
        
        // Try to get from cache first
        $price = Cache::get($cacheKey);
        
        if ($price !== null) {
            return response()->json($price);
        }
        
        // Determine target date (latest available)
        $targetDate = today();
        $hasToday = PriceLog::where('effective_date', $targetDate)->exists();
        
        if (!$hasToday) {
            $latest = PriceLog::max('effective_date');
            if ($latest) {
                $targetDate = \Illuminate\Support\Carbon::parse($latest)->startOfDay();
            }
        }

        // Query database
        $priceLog = PriceLog::with(['provider', 'type'])
            ->whereHas('provider', function ($query) use ($provider) {
                $query->where('slug', $provider);
            })
            ->whereHas('type', function ($query) use ($type) {
                $query->where('slug', $type);
            })
            ->where('effective_date', $targetDate)
            ->first();
        
        // Return 404 if not found
        if (!$priceLog) {
            return response()->json(
                ['message' => 'Price not found for the specified provider and type'],
                404
            );
        }
        
        // Format response
        $price = [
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
        
        // Update cache with 1-hour TTL
        Cache::put($cacheKey, $price, CacheKeys::PRICES_TTL);
        
        return response()->json($price);
    }
}
