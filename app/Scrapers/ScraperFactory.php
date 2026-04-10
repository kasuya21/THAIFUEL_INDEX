<?php

namespace App\Scrapers;

use Exception;

class ScraperFactory
{
    public static function create(string $provider): ScraperInterface
    {
        return match (strtolower($provider)) {
            'ptt'      => new PTTScraper(),
            'bangchak' => new BangchakScraper(),
            'shell'    => new ShellScraper(),
            'esso', 'caltex' => new EssoScraper(),
            'irpc'     => new IRPCScraper(),
            'pt'       => new PTScraper(),
            'susco'    => new SuscoScraper(),
            'pure'     => new PureScraper(),
            default    => throw new Exception("Unsupported provider: {$provider}"),
        };
    }
}
