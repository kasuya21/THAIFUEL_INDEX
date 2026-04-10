<?php

namespace App\Constants;

class CacheKeys
{
    // Price cache keys
    public const PRICES_CURRENT = 'prices:current';
    public const PRICE_SPECIFIC = 'prices:{provider_id}:{type_id}';
    
    // Chart cache keys
    public const CHART_7D = 'charts:7d:{provider_id}:{type_id}';
    public const CHART_30D = 'charts:30d:{provider_id}:{type_id}';
    public const CHART_365D = 'charts:365d:{provider_id}:{type_id}';
    
    // Cache TTLs (in seconds)
    public const PRICES_TTL = 3600; // 1 hour
    public const CHART_TTL = 86400; // 24 hours
    
    public static function priceSpecific(int $providerId, int $typeId): string
    {
        return "prices:{$providerId}:{$typeId}";
    }
    
    public static function chartData(string $period, int $providerId, int $typeId): string
    {
        return "charts:{$period}:{$providerId}:{$typeId}";
    }
}
