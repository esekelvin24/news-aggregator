<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ArticlesService;
use App\Repositories\ArticleRepository;
use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;

class ArticlesServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function it_returns_paginated_articles_based_on_filters()
    {
        $filters = [
            'search' => 'example',
            'from_date' => '2025-01-01',
            'to_date' => '2025-12-31',
            'sources' => ['NYTimes'],
            'categories' => ['Sports'],
            'authors' => ['John Doe'],
            'per_page' => 2,
        ];

        $articles = collect([
            new Article([
                'id' => 1,
                'title' => 'NYT Headline Example',
                'description' => 'Short description',
                'content' => 'Full article content...',
                'author' => 'John Doe',
                'source' => 'NYTimes',
                'category' => 'Sports',
                'url' => 'https://www.nytimes.com/...',
                'image_url' => 'https://image.url/...',
                'published_at' => '2025-11-29 12:49:41',
            ]),
        ]);

        $queryMock = Mockery::mock();
        $queryMock->shouldReceive('where')->andReturnSelf();
        $queryMock->shouldReceive('whereDate')->andReturnSelf();
        $queryMock->shouldReceive('whereIn')->andReturnSelf();
        $queryMock->shouldReceive('orderBy')->andReturnSelf();
        $queryMock->shouldReceive('paginate')->with(2)->andReturn(
            new LengthAwarePaginator($articles, 1, 2)
        );
        $queryMock->shouldReceive('withQueryString')->andReturnSelf();

        $repoMock = Mockery::mock(ArticleRepository::class);
        $repoMock->shouldReceive('query')->once()->andReturn($queryMock);

        // Bind the mock into the service container so the service uses it
        $this->app->instance(ArticleRepository::class, $repoMock);

        $service = $this->app->make(ArticlesService::class);
        $result = $service->getArticles($filters);

        $this->assertNotNull($result);
        $this->assertEquals(1, $result->total());
        $this->assertEquals('NYT Headline Example', $result->first()->title);
    }

    /** @test */
    public function it_returns_article_by_id()
    {
        // Create a fake Article instance
        $article = new \App\Models\Article([
            'id' => 1,
            'title' => 'Single Article',
        ]);

        // Mock the repository
        $repoMock = \Mockery::mock(\App\Repositories\ArticleRepository::class);
        $repoMock->shouldReceive('findById')
            ->once()
            ->with(1)
            ->andReturn($article);

        // Inject the mock directly into the service
        $service = new \App\Services\ArticlesService($repoMock);

        // Call the service method
        $result = $service->getArticleById(1);

        $this->assertNotNull($result);
        $this->assertEquals(1, $result->id);
        $this->assertEquals('Single Article', $result->title);
    }


}
