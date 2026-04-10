<?php

namespace App\Scrapers;

/**
 * Interface for oil price scrapers
 * 
 * All provider-specific scrapers must implement this interface
 */
interface ScraperInterface
{
    /**
     * Fetch prices from the provider
     * 
     * @return array Array of prices in format: [['type' => 'Gasohol 95', 'price' => 35.50], ...]
     * @throws \Exception If fetch fails
     */
    public function fetch(): array;
}
