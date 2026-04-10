<?php

namespace App\Services;

use App\Models\PriceLog;

/**
 * Service for calculating price changes and determining status
 */
class PriceChangeService
{
    /**
     * Calculate price change and determine status
     * 
     * Compares new price to most recent previous price for same provider/type
     * Status: "UP" if change > 0, "DOWN" if change < 0, "STABLE" if change == 0, "INITIAL" if no previous
     * 
     * @param int $provider_id Provider ID
     * @param int $type_id Oil type ID
     * @param float $new_price New price
     * @param string $effective_date Effective date (YYYY-MM-DD)
     * @return array ['change' => float|null, 'status' => string]
     */
    public function calculateChange(int $provider_id, int $type_id, float $new_price, string $effective_date): array
    {
        // Find most recent previous price for same provider and type
        $previous = PriceLog::where('provider_id', $provider_id)
            ->where('type_id', $type_id)
            ->where('effective_date', '<', $effective_date)
            ->orderBy('effective_date', 'desc')
            ->first();

        // If no previous price, return INITIAL status
        if (!$previous) {
            return [
                'change' => null,
                'status' => 'INITIAL',
            ];
        }

        // Calculate change
        $change = round($new_price - $previous->price, 2);

        // Determine status based on change
        if ($change > 0) {
            $status = 'UP';
        } elseif ($change < 0) {
            $status = 'DOWN';
        } else {
            $status = 'STABLE';
        }

        return [
            'change' => $change,
            'status' => $status,
        ];
    }
}
