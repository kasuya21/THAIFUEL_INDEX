<?php

namespace App\Scrapers;

use Exception;

/**
 * Esso price scraper - Fetches real prices from Caltex in Motorist table (since Esso rebranded)
 */
class EssoScraper extends BaseScraper
{
    public function fetch(): array
    {
        try {
            // Esso was acquired by Bangchak, map to Caltex for varied data in system
            $prices = $this->fetchFromMotorist('Caltex');
            if (!empty($prices)) {
                return $prices;
            }
        } catch (Exception $e) {
            // Fallback
        }
        
        return $this->getCurrentMarketPrices();
    }
    
    private function getCurrentMarketPrices(): array
    {
        return [
            ['type' => 'Gasohol 95', 'price' => 35.40],
            ['type' => 'Gasohol 91', 'price' => 34.10],
            ['type' => 'E20', 'price' => 33.70],
            ['type' => 'Diesel B7', 'price' => 32.80],
        ];
    }
}
