<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AuthService;
use App\Services\TokenService;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\DTO\Responses\UserResource;
use Mockery;

class AuthServiceTest extends TestCase
{
    protected $tokenServiceMock;
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock TokenService
        $this->tokenServiceMock = Mockery::mock(TokenService::class);

        // Inject the mock into AuthService
        $this->authService = new AuthService($this->tokenServiceMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function it_returns_failure_when_credentials_are_invalid()
    {
        // Fake Auth attempt to return false
        Auth::shouldReceive('attempt')
            ->once()
            ->with(['email' => 'john@example.com', 'password' => 'wrongpass'])
            ->andReturn(false);

        $result = $this->authService->attemptLogin('john@example.com', 'wrongpass');

        $this->assertFalse($result['success']);
        $this->assertNull($result['data']);
    }

    /** @test */
    public function it_returns_success_with_token_when_credentials_are_valid()
    {
        $user = new User([
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        // Fake Auth attempt and Auth::user()
        Auth::shouldReceive('attempt')
            ->once()
            ->with(['email' => 'john@example.com', 'password' => 'secret'])
            ->andReturn(true);

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($user);

        // Fake token creation
        $this->tokenServiceMock->shouldReceive('createToken')
            ->once()
            ->with($user)
            ->andReturn([
                'access_token' => 'fake_token',
                'token_type' => 'bearer',
                'expires_at' => now()->addHour()->toDateTimeString(),
            ]);

        $result = $this->authService->attemptLogin('john@example.com', 'secret');

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('access_token', $result['data']);
        $this->assertEquals('fake_token', $result['data']['access_token']);
        $this->assertInstanceOf(UserResource::class, $result['data']['user']);
    }
}
