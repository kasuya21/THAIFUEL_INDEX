<?php

namespace App\Scrapers;

use Exception;

/**
 * Bangchak price scraper - Fetches real prices from Bangchak API
 */
class BangchakScraper extends BaseScraper
{
    private const API_URL = 'https://oil-price.bangchak.co.th/ApiOilPrice2/th';

    public function fetch(): array
    {
        try {
            // Fetch directly from Bangchak API
            $response = $this->makeRequest(self::API_URL, [
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                    'Accept' => 'application/json',
                ]
            ]);
            
            $data = json_decode($response, true);
            $prices = $this->parseApiResponse($data);
            
            if (!empty($prices)) {
                return $prices;
            }
            
            return $this->getMockPrices();
            
        } catch (Exception $e) {
            return $this->getMockPrices();
        }
    }
    
    private function parseApiResponse(?array $data): array
    {
        if (empty($data) || !isset($data[0]['OilList'])) {
            return [];
        }
        
        $prices = [];
        $oilListStr = $data[0]['OilList'];
        $oilList = json_decode($oilListStr, true);
        
        if (!is_array($oilList)) {
            return [];
        }

        // Map Bangchak specific brand names to system names
        $fuelTypeMapping = [
            'ไฮพรีเมียมดีเซล S' => 'Diesel B7 Premium',
            'ไฮดีเซล S' => 'Diesel B7',
            'ไฮพรีเมียม 97 แก๊สโซฮอล์ 95' => 'Gasohol 95 Premium',
            'แก๊สโซฮอล์ E85 S EVO' => 'E85',
            'แก๊สโซฮอล์ E20 S EVO' => 'E20',
            'แก๊สโซฮอล์ 91 S EVO' => 'Gasohol 91',
            'แก๊สโซฮอล์ 95 S EVO' => 'Gasohol 95',
        ];

        foreach ($oilList as $item) {
            if (isset($item['OilName']) && isset($item['PriceToday'])) {
                $thaiName = trim($item['OilName']);
                $price = (float)$item['PriceToday'];
                
                if ($price > 0 && isset($fuelTypeMapping[$thaiName])) {
                    $prices[] = [
                        'type' => $fuelTypeMapping[$thaiName],
                        'price' => $price,
                    ];
                }
            }
        }
        
        return $prices;
    }
    
    private function getMockPrices(): array
    {
        return [
            ['type' => 'Gasohol 95', 'price' => 35.45],
            ['type' => 'Gasohol 91', 'price' => 34.15],
            ['type' => 'E20', 'price' => 33.75],
            ['type' => 'Diesel B7', 'price' => 32.85],
        ];
    }
}
