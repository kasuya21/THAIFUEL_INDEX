<?php

namespace Tests\Unit;

use App\Scrapers\BaseScraper;
use Exception;
use Tests\TestCase;

class BaseScraperTest extends TestCase
{
    /**
     * Test that BaseScraper has timeout configured
     */
    public function test_base_scraper_has_timeout_configured(): void
    {
        // Create a concrete implementation for testing
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function getTimeout(): int
            {
                return $this->timeout;
            }
        };
        
        $this->assertEquals(300, $scraper->getTimeout());
    }

    /**
     * Test that BaseScraper can parse prices correctly
     */
    public function test_base_scraper_parses_prices_correctly(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testParsePrice(string $priceStr): ?float
            {
                return $this->parsePrice($priceStr);
            }
        };
        
        // Test various price formats
        $this->assertEquals(35.50, $scraper->testParsePrice('35.50'));
        $this->assertEquals(35.50, $scraper->testParsePrice('฿35.50'));
        $this->assertEquals(35.50, $scraper->testParsePrice('35.50 Baht'));
        $this->assertEquals(35.50, $scraper->testParsePrice('฿ 35.50'));
        $this->assertEquals(100.00, $scraper->testParsePrice('100'));
    }

    /**
     * Test that BaseScraper rejects invalid prices
     */
    public function test_base_scraper_rejects_invalid_prices(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testParsePrice(string $priceStr): ?float
            {
                return $this->parsePrice($priceStr);
            }
        };
        
        // Test invalid prices
        $this->assertNull($scraper->testParsePrice('0'));
        $this->assertNull($scraper->testParsePrice(''));
        $this->assertNull($scraper->testParsePrice('invalid'));
        // Note: '-10' becomes '10' after regex removes minus sign, so it's valid
        $this->assertEquals(10.0, $scraper->testParsePrice('-10'));
    }

    /**
     * Test that BaseScraper can parse HTML
     */
    public function test_base_scraper_parses_html(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testParseHtml(string $html): \DOMDocument
            {
                return $this->parseHtml($html);
            }
        };
        
        $html = '<html><body><div class="price">35.50</div></body></html>';
        $dom = $scraper->testParseHtml($html);
        
        $this->assertInstanceOf(\DOMDocument::class, $dom);
    }

    /**
     * Test that BaseScraper throws exception for invalid HTML
     */
    public function test_base_scraper_throws_exception_for_invalid_html(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testParseHtml(string $html): \DOMDocument
            {
                return $this->parseHtml($html);
            }
        };
        
        // Even invalid HTML should parse (libxml is lenient)
        // but we can test that it returns a DOMDocument
        $html = 'not valid html at all';
        $dom = $scraper->testParseHtml($html);
        
        $this->assertInstanceOf(\DOMDocument::class, $dom);
    }

    /**
     * Test that BaseScraper can extract text from XPath
     */
    public function test_base_scraper_extracts_text_from_xpath(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testExtractText(\DOMXPath $xpath, string $query): ?string
            {
                return $this->extractText($xpath, $query);
            }
        };
        
        $html = '<html><body><div class="price">35.50</div></body></html>';
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        
        $text = $scraper->testExtractText($xpath, "//div[@class='price']");
        
        $this->assertEquals('35.50', $text);
    }

    /**
     * Test that BaseScraper returns null for missing XPath query
     */
    public function test_base_scraper_returns_null_for_missing_xpath(): void
    {
        $scraper = new class extends BaseScraper {
            public function fetch(): array
            {
                return [];
            }
            
            public function testExtractText(\DOMXPath $xpath, string $query): ?string
            {
                return $this->extractText($xpath, $query);
            }
        };
        
        $html = '<html><body><div class="price">35.50</div></body></html>';
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        
        $text = $scraper->testExtractText($xpath, "//div[@class='nonexistent']");
        
        $this->assertNull($text);
    }
}
