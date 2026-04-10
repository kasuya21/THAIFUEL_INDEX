<?php

namespace App\Scrapers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Exception;

/**
 * Base scraper class with common functionality
 */
abstract class BaseScraper implements ScraperInterface
{
    protected Client $client;
    protected int $timeout = 300; // 5 minutes

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => $this->timeout,
            'connect_timeout' => 10,
        ]);
    }

    /**
     * Make HTTP request with error handling
     * 
     * @param string $url URL to fetch
     * @param array $options Guzzle options
     * @return string Response body
     * @throws Exception If request fails
     */
    protected function makeRequest(string $url, array $options = []): string
    {
        try {
            $response = $this->client->get($url, $options);
            return $response->getBody()->getContents();
        } catch (RequestException $e) {
            throw new Exception("Failed to fetch from {$url}: " . $e->getMessage());
        }
    }

    /**
     * Parse HTML content
     * 
     * @param string $html HTML content
     * @return \DOMDocument
     * @throws Exception If parsing fails
     */
    protected function parseHtml(string $html): \DOMDocument
    {
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        
        if (!$dom->loadHTML($html)) {
            throw new Exception("Failed to parse HTML");
        }
        
        libxml_clear_errors();
        return $dom;
    }

    /**
     * Extract text from XPath query
     * 
     * @param \DOMXPath $xpath XPath object
     * @param string $query XPath query
     * @return string|null
     */
    protected function extractText(\DOMXPath $xpath, string $query): ?string
    {
        $nodes = $xpath->query($query);
        if ($nodes && $nodes->length > 0) {
            return trim($nodes->item(0)->textContent);
        }
        return null;
    }

    /**
     * Parse price string to float
     * 
     * @param string $priceStr Price string (e.g., "35.50", "฿35.50")
     * @return float|null
     */
    protected function parsePrice(string $priceStr): ?float
    {
        // Remove currency symbols and whitespace
        $cleaned = preg_replace('/[^\d.]/', '', $priceStr);
        $price = (float) $cleaned;
        
        return $price > 0 ? $price : null;
    }
    protected function fetchFromMotorist(string $providerMapName): array
    {
        $html = \Illuminate\Support\Facades\Cache::remember('motorist_prices_html', 3600, function () {
            return $this->makeRequest('https://www.motorist.co.th/petrol-prices', [
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
                ]
            ]);
        });

        $dom = $this->parseHtml($html);
        $xpath = new \DOMXPath($dom);
        
        $prices = [];
        
        $providerColumns = [
            'PTT'      => 1,
            'Bangchak' => 2,
            'Shell'    => 3,
            'Caltex'   => 4,
            'IRPC'     => 5,
            'PT'       => 6,
            'Susco'    => 7,
            'Pure'     => 8,
        ];
        
        $targetColumn = $providerColumns[$providerMapName] ?? 1;
        
        $rows = $xpath->query("//table[contains(@class, 'table-borderless')]//tr");
        if (!$rows || $rows->length === 0) {
            return [];
        }
        
        // Map every possible Thai name variation from Motorist
        $fuelTypeMapping = [
            'แก๊สโซฮอล 95'          => 'Gasohol 95',
            'แก๊สโซฮอล์ 95'         => 'Gasohol 95',
            'แก๊สโซฮอล์ 95 พรีเมียม' => 'Gasohol 95 Premium',
            'แก๊สโซฮอล 95 พรีเมียม'  => 'Gasohol 95 Premium',
            'เบนซิน 95'              => 'Benzine 95',
            'บนซิน 95'               => 'Benzine 95',
            'แก๊สโซฮอล 91'          => 'Gasohol 91',
            'แก๊สโซฮอล์ 91'         => 'Gasohol 91',
            'แก๊สโซฮอล E20'         => 'E20',
            'แก๊สโซฮอล์ E20'        => 'E20',
            'แก๊สโซฮอล E85'         => 'E85',
            'แก๊สโซฮอล์ E85'        => 'E85',
            'ดีเซล B7'              => 'Diesel B7',
            'ดีเซล B7 พรีเมียม'     => 'Diesel B7 Premium',
        ];

        foreach ($rows as $row) {
            $cells = $xpath->query(".//td", $row);
            if ($cells && $cells->length > $targetColumn) {
                $thaiGradeName = trim($cells->item(0)->textContent);
                $priceStr = trim($cells->item($targetColumn)->textContent);
                
                if ($priceStr === '-' || $priceStr === '') {
                    continue;
                }
                
                $price = $this->parsePrice($priceStr);
                
                if ($price !== null && isset($fuelTypeMapping[$thaiGradeName])) {
                    $prices[] = [
                        'type' => $fuelTypeMapping[$thaiGradeName],
                        'price' => $price,
                    ];
                }
            }
        }
        
        return $prices;
    }
}
