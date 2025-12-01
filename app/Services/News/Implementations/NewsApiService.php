<?php

namespace App\Services\News\Implementations;

use App\Services\News\Interfaces\NewsApiInterface;
use Illuminate\Support\Facades\Http;

class NewsApiService implements NewsApiInterface
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('news.newsapi.api_key');
        $this->baseUrl = config('news.newsapi.url');
    }

    /**
     * Fetch articles from NewsAPI.org
     *
     * @param array $params Optional query params like 'q', 'category', 'country', 'sources'
     * @return array
     */
    public function fetchArticles(array $params = []): array
    {
        $query = array_merge($params, [
            'apiKey' => $this->apiKey,
        ]);

        $response = Http::get($this->baseUrl, $query);

        if ($response->failed()) {
            \Log::error('NewsAPI fetch failed', ['response' => $response->body()]);
            return [];
        }

        $data = $response->json();

        if (!isset($data['articles'])) {
            return [];
        }

        // Map API results into a standardized format
        $articles = [];
        foreach ($data['articles'] as $item) {
            $articles[] = [
                'title'        => $item['title'] ?? null,
                'description'  => $item['description'] ?? null,
                'content'      => $item['content'] ?? null,
                'author'       => $item['author'] ?? null,
                'source'       => $item['source']['name'] ?? 'NewsAPI',
                'category'     => $params['category'] ?? null,
                'url'          => $item['url'] ?? null,
                'image_url'    => $item['urlToImage'] ?? null,
                'published_at' => date('Y-m-d H:i:s', strtotime($item['publishedAt'])) ?? null,
            ];
        }

        return $articles;
    }
}
