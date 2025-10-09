<?php

namespace Tests\Feature\Middleware;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ApiKeyMiddlewareTest extends TestCase
{
    public const uri = 'api/dummy-endpoint';

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['api', \App\Http\Middleware\ApiKeyMiddleware::class])
            ->get(self::uri, fn () => response()->json(['success' => true]));
    }

    public function test_request_fails_without_api_key()
    {
        $response = $this->getJson(self::uri);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Unauthorized: Invalid or missing API key.',
        ]);
    }

    public function test_request_fails_with_wrong_api_key()
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'wrong-key',
        ])->getJson(self::uri);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Unauthorized: Invalid or missing API key.',
        ]);
    }

    public function test_request_succeeds_with_correct_api_key()
    {
        $correctKey = config('app.api_key');

        $response = $this->withHeaders([
            'X-API-KEY' => $correctKey,
        ])->getJson(self::uri);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }
}
