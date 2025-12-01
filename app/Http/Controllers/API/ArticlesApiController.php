<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DTO\Requests\ArticlesFilterRequest;
use App\DTO\Responses\ArticleResource;
use App\Services\ArticlesService;
use App\Helpers\ApiResponse;

/**
 * @OA\Tag(name="Articles", description="News Article API endpoints")
 */
class ArticlesApiController extends Controller
{
    protected ArticlesService $articlesService;

    public function __construct(ArticlesService $articlesService)
    {
        $this->articlesService = $articlesService;
    }

    /**
     * @OA\Get(
     *     path="/v1/articles",
     *     tags={"Articles"},
     *     summary="Get paginated articles",
     *     security={{"sanctum":{}}},
     *     description="Returns paginated list of news articles with optional search, date filters, and user preferences",
     *
     *     @OA\Parameter(name="search", in="query", description="Search keyword", @OA\Schema(type="string")),
     *     @OA\Parameter(name="from_date", in="query", description="Start date filter", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="to_date", in="query", description="End date filter", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="sources[]", in="query", description="Filter by sources", style="form", explode=true,
     *         @OA\Schema(type="array", @OA\Items(type="string"))
     *     ),
     *     @OA\Parameter(name="categories[]", in="query", description="Filter by categories", style="form", explode=true,
     *         @OA\Schema(type="array", @OA\Items(type="string"))
     *     ),
     *     @OA\Parameter(name="authors[]", in="query", description="Filter by authors", style="form", explode=true,
     *         @OA\Schema(type="array", @OA\Items(type="string"))
     *     ),
     *     @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", default=20)),
     *     @OA\Parameter(name="page", in="query", description="Current Page", @OA\Schema(type="integer", default=1)),
     *
     *     @OA\Response(response=200, description="Successful response"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function index(ArticlesFilterRequest $request)
    {
        $filters = $request->validated();
        $articles = $this->articlesService->getArticles($filters);

        // Transform only the items
        $data = ArticleResource::collection($articles)->resolve();

        // Return using ApiResponse
        return ApiResponse::success('Articles fetched successfully', [
            'data' => $data,
            'meta' => [
                'current_page' => $articles->currentPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
                'last_page'    => $articles->lastPage(),
                'first_page_url' => $articles->url(1),
                'last_page_url'  => $articles->url($articles->lastPage()),
                'next_page_url'  => $articles->nextPageUrl(),
                'prev_page_url'  => $articles->previousPageUrl(),
            ],
        ]);
    }


    /**
     * @OA\Get(
     *     path="/v1/articles/{id}",
     *     tags={"Articles"},
     *     summary="Get single article",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful response"),
     *     @OA\Response(response=404, description="Article not found"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function show($id)
    {

        $result = $this->articlesService->getArticleById($id);
        return ApiResponse::success('Articles Details fetched successfully', new ArticleResource($result));

    }
}
