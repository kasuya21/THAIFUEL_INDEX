<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ScrapeMarketNews extends Command
{
    protected $signature = 'scrape:market-news';
    protected $description = 'Scrape latest energy market news';

    public function handle()
    {
        $this->info("Starting market news scrape...");
        (new \App\Scrapers\MarketNewsScraper())->scrape();
        $this->info("Market news scrape completed!");
    }
}
