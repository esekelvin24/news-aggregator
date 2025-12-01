<?php

namespace App\Services\News;

use App\Services\News\Implementations\GuardianService;
use App\Services\News\Implementations\NytService;
use App\Services\News\Implementations\OpenNewsService;
use App\Services\News\Implementations\NewsApiService;
use App\Models\Article;

class NewsAggregatorService
{
    protected GuardianService $guardian;
    protected NytService $nyt;
    protected OpenNewsService $openNews;
    protected NewsApiService $newsApi;

    public function __construct(
        GuardianService $guardian,
        NytService $nyt,
        OpenNewsService $openNews,
        NewsApiService $newsApi
    ) {
        $this->guardian = $guardian;
        $this->nyt = $nyt;
        //$this->openNews = $openNews;
        $this->newsApi = $newsApi;
    }

    /**
     * Fetch and store articles from all sources
     */
    public function fetchAndStoreArticles()
    {
        $allArticles = [];

        $allArticles = array_merge($allArticles, $this->guardian->fetchArticles());
        $allArticles = array_merge($allArticles, $this->nyt->fetchTopStories());
        //$allArticles = array_merge($allArticles, $this->openNews->fetchArticles());
        $allArticles = array_merge($allArticles, $this->newsApi->fetchArticles());

        foreach ($allArticles as $articleData) {
            // Save in database, skip duplicates using unique URL
            Article::updateOrCreate(
                ['url' => $articleData['url']],
                $articleData
            );
        }
    }
}
