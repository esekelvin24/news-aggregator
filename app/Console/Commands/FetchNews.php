<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\News\NewsAggregatorService;


class FetchNews extends Command
{
     protected $signature = 'news:fetch';
    protected $description = 'Fetch latest news articles from all sources';

    protected NewsAggregatorService $aggregator;

    public function __construct(NewsAggregatorService $aggregator)
    {
        parent::__construct();
        $this->aggregator = $aggregator;
    }

    public function handle()
    {
        $this->info('Fetching news...');
        $this->aggregator->fetchAndStoreArticles();
        $this->info('News fetched and stored successfully!');
    }
}
