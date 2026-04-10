<?php

namespace App\Scrapers;

use App\Models\MarketNews;
use Carbon\Carbon;
use SimpleXMLElement;
use Illuminate\Support\Facades\Log;

class MarketNewsScraper
{
    protected $url = 'https://news.google.com/rss/search?q=%E0%B8%A3%E0%B8%B2%E0%B8%84%E0%B8%B2%E0%B8%92%E0%B8%B3%E0%B8%A1%E0%B8%B1%E0%B8%99&hl=th&gl=TH&ceid=TH:th';

    public function scrape()
    {
        try {
            $response = \Illuminate\Support\Facades\Http::get($this->url);
            if (!$response->successful()) {
                Log::error("Failed to load RSS feed from {$this->url}: " . $response->status());
                return;
            }

            $xml = simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if (!$xml) {
                Log::error("Failed to parse RSS feed from {$this->url}");
                return;
            }

            foreach ($xml->channel->item as $item) {
                $title = (string)$item->title;
                // Google News titles usually end with " - Source Name"
                $titleParts = explode(' - ', $title);
                $source = count($titleParts) > 1 ? array_pop($titleParts) : 'News';
                $cleanTitle = implode(' - ', $titleParts);

                MarketNews::updateOrCreate(
                    ['link' => (string)$item->link],
                    [
                        'title' => $cleanTitle,
                        'description' => strip_tags((string)$item->description),
                        'image_url' => null, // Google News RSS doesn't provide images directly
                        'source' => $source,
                        'published_at' => Carbon::parse((string)$item->pubDate),
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error("MarketNewsScraper Error: " . $e->getMessage());
        }
    }

    protected function extractFirstImage($content)
    {
        if (preg_match('/<img.+?src="(.+?)"/', $content, $matches)) {
            return $matches[1];
        }
        return null; // Fallback to a default image in frontend if null
    }
}
