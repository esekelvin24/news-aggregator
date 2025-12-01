<?php

namespace App\Services;


use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\DTO\Resources\ArticleResource;

/**
 * @OA\Schema(
 *     schema="Article",
 *     type="object",
 *     title="Article Model",
 *     required={"id", "title", "source", "published_at"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="NYT Headline Example"),
 *     @OA\Property(property="description", type="string", example="Short description"),
 *     @OA\Property(property="content", type="string", example="Full article content..."),
 *     @OA\Property(property="author", type="string", example="John Doe"),
 *     @OA\Property(property="source", type="string", example="NYTimes"),
 *     @OA\Property(property="category", type="string", example="Sports"),
 *     @OA\Property(property="url", type="string", example="https://www.nytimes.com/..."),
 *     @OA\Property(property="image_url", type="string", example="https://image.url/..."),
 *     @OA\Property(property="published_at", type="string", format="date-time", example="2025-11-29 12:49:41")
 * )
 */
class ArticlesService
{

    protected $articleRepository;

    public function __construct(ArticleRepository $articleRepository)
    {
         $this->articleRepository = $articleRepository;
    }

    public function getArticles(array $filters)
    {
        $query = $this->articleRepository->query();

        // Keyword search
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%$search%")
                ->orWhere('description', 'LIKE', "%$search%")
                ->orWhere('content', 'LIKE', "%$search%");
            });
        }

        // Date range filter
        if (!empty($filters['from_date'])) {
            $query->whereDate('published_at', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('published_at', '<=', $filters['to_date']);
        }

       // User preferences filters
        if (!empty($filters['sources']) && is_array($filters['sources'])) {
            $query->whereIn('source', $filters['sources']);
        }

        if (!empty($filters['categories']) && is_array($filters['categories'])) {
            $query->whereIn('category', $filters['categories']);
        }

        if (!empty($filters['authors']) && is_array($filters['authors'])) {
            $query->whereIn('author', $filters['authors']);
        }

        $perPage = $filters['per_page'] ?? 20;

        return $query
            ->orderBy('published_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }


    public function getArticleById(int $id)
    {
         return $this->articleRepository->findById($id);
    }
}
