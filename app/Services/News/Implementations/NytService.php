<?php

namespace App\Services\News\Implementations;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class NytService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('news.nytimes.api_key');
        $this->baseUrl = config('news.nytimes.url');
    }

    /**
     * NYT - Fetch All News (Content API)
     * This method name MUST match what the aggregator is calling.
     */
    public function fetchTopStories(): array
    {
        $url = $this->baseUrl . "news/v3/content/all/all.json";

        $response = Http::get($url, [
            'api-key' => $this->apiKey
        ]);

        if ($response->failed()) {
            \Log::error('NYT Content API failed', ['response' => $response->body()]);
            return [];
        }

        $items = $response->json()['results'] ?? [];

        return $this->mapArticles($items, 'NYTimes');
    }

    /**
     * Map the Content API response
     */
    protected function mapArticles(array $articles, string $source = 'NYT'): array
    {
        $mapped = [];

        foreach ($articles as $item) {

            // safely extract multimedia
            $image = null;
            if (!empty($item['multimedia']) && isset($item['multimedia'][0]['url'])) {
                $image = $item['multimedia'][0]['url'];
            }

            $mapped[] = [
                'title'        => $item['title'] ?? null,
                'description'  => $item['abstract'] ?? null,
                'content'      => $item['abstract'] ?? null,
                'author'       => $item['byline'] ?? null,
                'source'       => $source,
                'category'     => $item['section'] ?? null,
                'url'          => $item['url'] ?? null,
                'image_url'    => $image,
                'published_at' => isset($item['published_date'])
                    ? Carbon::parse($item['published_date'])->toDateTimeString()
                    : null,
            ];
        }

        return $mapped;
    }
}
