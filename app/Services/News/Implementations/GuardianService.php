<?php

namespace App\Services\News\Implementations;

use Illuminate\Support\Facades\Http;

class GuardianService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('news.guardian.api_key');
        $this->baseUrl = config('news.guardian.url');
    }

    /**
     * Fetch articles from The Guardian API
     *
     * @param array $params Optional query params like 'q', 'section', 'from-date', 'to-date'
     * @return array
     */
    public function fetchArticles(array $params = []): array
    {
        $query = array_merge($params, [
            'api-key' => $this->apiKey,
            'show-fields' => 'all',
        ]);

        $response = Http::get($this->baseUrl . 'search', $query);

        if ($response->failed()) {
            // Log the error if you want
            \Log::error('Guardian API fetch failed', ['response' => $response->body()]);
            return [];
        }

        $data = $response->json();

        if (!isset($data['response']['results'])) {
            return [];
        }

        // Map API results into a consistent format
        $articles = [];
        foreach ($data['response']['results'] as $item) {
            $fields = $item['fields'] ?? [];

            $articles[] = [
                'title'        => $item['webTitle'] ?? null,
                'description'  => $fields['trailText'] ?? null,
                'content'      => $fields['bodyText'] ?? null,
                'author'       => $fields['byline'] ?? null,
                'source'       => 'Guardian',
                'category'     => $item['sectionName'] ?? null,
                'url'          => $item['webUrl'] ?? null,
                'image_url'    => $fields['thumbnail'] ?? null,
                'published_at' => date('Y-m-d H:i:s', strtotime($item['webPublicationDate'])) ?? null,
            ];
        }

        return $articles;
    }
}
