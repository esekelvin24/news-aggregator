<?php

namespace App\Services\News\Implementations;

use App\Services\News\Interfaces\NewsApiInterface;
use Illuminate\Support\Facades\Http;

class OpenNewsService implements NewsApiInterface
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('news.opennews.api_key');
        $this->baseUrl = config('news.opennews.url');
    }

    /**
     * Fetch articles from OpenNews API
     *
     * @param array $params Optional query params like 'q', 'category', 'from', 'to'
     * @return array
     */
    public function fetchArticles(array $params = []): array
    {
        $query = array_merge($params, [
            'apiKey' => $this->apiKey,
        ]);

        $response = Http::get($this->baseUrl, $query);

        if ($response->failed()) {
            \Log::error('OpenNews fetch failed', ['response' => $response->body()]);
            return [];
        }

        $articles = $response->json()['data'] ?? [];

        return $this->mapArticles($articles);
    }

    /**
     * Map OpenNews response to standardized format
     *
     * @param array $articles
     * @return array
     */
    protected function mapArticles(array $articles): array
    {
        $mapped = [];

        foreach ($articles as $item) {
            $mapped[] = [
                'title'        => $item['title'] ?? null,
                'description'  => $item['description'] ?? null,
                'content'      => $item['content'] ?? $item['description'] ?? null,
                'author'       => $item['author'] ?? null,
                'source'       => $item['source'] ?? 'OpenNews',
                'category'     => $item['category'] ?? null,
                'url'          => $item['url'] ?? null,
                'image_url'    => $item['image_url'] ?? null,
                'published_at' => date('Y-m-d H:i:s', strtotime($item['published_at'])) ?? null,
            ];
        }

        return $mapped;
    }
}
