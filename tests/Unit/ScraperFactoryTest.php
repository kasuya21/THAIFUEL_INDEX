<?php

namespace Tests\Unit;

use App\Scrapers\ScraperFactory;
use App\Scrapers\ScraperInterface;
use App\Scrapers\PTTScraper;
use App\Scrapers\BangchakScraper;
use App\Scrapers\ShellScraper;
use App\Scrapers\EssoScraper;
use Exception;
use Tests\TestCase;

class ScraperFactoryTest extends TestCase
{
    /**
     * Test that factory creates PTT scraper
     */
    public function test_factory_creates_ptt_scraper(): void
    {
        $scraper = ScraperFactory::create('ptt');
        
        $this->assertInstanceOf(PTTScraper::class, $scraper);
        $this->assertInstanceOf(ScraperInterface::class, $scraper);
    }

    /**
     * Test that factory creates Bangchak scraper
     */
    public function test_factory_creates_bangchak_scraper(): void
    {
        $scraper = ScraperFactory::create('bangchak');
        
        $this->assertInstanceOf(BangchakScraper::class, $scraper);
        $this->assertInstanceOf(ScraperInterface::class, $scraper);
    }

    /**
     * Test that factory creates Shell scraper
     */
    public function test_factory_creates_shell_scraper(): void
    {
        $scraper = ScraperFactory::create('shell');
        
        $this->assertInstanceOf(ShellScraper::class, $scraper);
        $this->assertInstanceOf(ScraperInterface::class, $scraper);
    }

    /**
     * Test that factory creates Esso scraper
     */
    public function test_factory_creates_esso_scraper(): void
    {
        $scraper = ScraperFactory::create('esso');
        
        $this->assertInstanceOf(EssoScraper::class, $scraper);
        $this->assertInstanceOf(ScraperInterface::class, $scraper);
    }

    /**
     * Test that factory handles case-insensitive provider names
     */
    public function test_factory_handles_case_insensitive_provider_names(): void
    {
        $scraperLower = ScraperFactory::create('ptt');
        $scraperUpper = ScraperFactory::create('PTT');
        $scraperMixed = ScraperFactory::create('PtT');
        
        $this->assertInstanceOf(PTTScraper::class, $scraperLower);
        $this->assertInstanceOf(PTTScraper::class, $scraperUpper);
        $this->assertInstanceOf(PTTScraper::class, $scraperMixed);
    }

    /**
     * Test that factory throws exception for unsupported provider
     */
    public function test_factory_throws_exception_for_unsupported_provider(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unsupported provider: unknown');
        
        ScraperFactory::create('unknown');
    }

    /**
     * Test that factory throws exception for empty provider
     */
    public function test_factory_throws_exception_for_empty_provider(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unsupported provider:');
        
        ScraperFactory::create('');
    }

    /**
     * Test that all created scrapers implement fetch method
     */
    public function test_all_scrapers_implement_fetch_method(): void
    {
        $providers = ['ptt', 'bangchak', 'shell', 'esso'];
        
        foreach ($providers as $provider) {
            $scraper = ScraperFactory::create($provider);
            
            $this->assertTrue(method_exists($scraper, 'fetch'));
            $this->assertTrue(is_callable([$scraper, 'fetch']));
        }
    }

    /**
     * Test that scrapers return array from fetch method
     */
    public function test_scrapers_return_array_from_fetch(): void
    {
        $providers = ['ptt', 'bangchak', 'shell', 'esso'];
        
        foreach ($providers as $provider) {
            $scraper = ScraperFactory::create($provider);
            $result = $scraper->fetch();
            
            $this->assertIsArray($result);
            $this->assertNotEmpty($result);
        }
    }

    /**
     * Test that scrapers return prices in correct format
     */
    public function test_scrapers_return_prices_in_correct_format(): void
    {
        $scraper = ScraperFactory::create('ptt');
        $prices = $scraper->fetch();
        
        foreach ($prices as $price) {
            $this->assertIsArray($price);
            $this->assertArrayHasKey('type', $price);
            $this->assertArrayHasKey('price', $price);
            $this->assertIsString($price['type']);
            $this->assertIsNumeric($price['price']);
            $this->assertGreaterThan(0, $price['price']);
        }
    }

    /**
     * Test that scrapers return all four oil types
     */
    public function test_scrapers_return_all_four_oil_types(): void
    {
        $expectedTypes = ['Gasohol 95', 'Gasohol 91', 'E20', 'Diesel B7'];
        $providers = ['ptt', 'bangchak', 'shell', 'esso'];
        
        foreach ($providers as $provider) {
            $scraper = ScraperFactory::create($provider);
            $prices = $scraper->fetch();
            
            $returnedTypes = array_column($prices, 'type');
            
            foreach ($expectedTypes as $type) {
                $this->assertContains($type, $returnedTypes, 
                    "Provider {$provider} did not return {$type}");
            }
        }
    }
}
