<?php

namespace App\Services\News\Interfaces;

interface NewsApiInterface
{
    /**
     * Fetch articles from the API.
     *
     * @param array $params
     * @return array
     */
    public function fetchArticles(array $params = []): array;
}
