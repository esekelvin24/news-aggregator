<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="News Aggregator API",
 *     version="v1",
 *     description="Backend API for News Aggregator project",
 *     @OA\Contact(
 *         email="support@newsaggregator.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost/news-aggregator/public/api",
 *     description="Local API server"
 * )
 */
class SwaggerInfo
{
    // This class is just for Swagger annotations
}
