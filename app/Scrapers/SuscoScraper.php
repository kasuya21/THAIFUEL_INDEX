<?php

namespace App\Scrapers;

use Exception;

class SuscoScraper extends BaseScraper
{
    public function fetch(): array
    {
        try {
            $prices = $this->fetchFromMotorist('Susco');
            if (!empty($prices)) return $prices;
        } catch (Exception $e) {}
        return $this->getFallback();
    }
    private function getFallback(): array { return [['type'=>'Gasohol 95','price'=>41.05],['type'=>'Gasohol 91','price'=>40.68],['type'=>'E20','price'=>36.05],['type'=>'Diesel B7','price'=>38.94]]; }
}
