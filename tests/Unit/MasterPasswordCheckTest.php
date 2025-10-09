<?php

namespace Tests\Unit;

use App\Http\Middleware\MasterPasswordCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class MasterPasswordCheckTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', MasterPasswordCheck::class])
            ->get('/dummy', fn() => response('ok'));
    }

    public function test_allows_request_if_authenticated_in_session()
    {
        $response = $this->withSession([
            'master_password_authenticated' => true,
        ])->get('/dummy');

        $response->assertStatus(Response::HTTP_OK);
        $response->assertSee('ok');
    }

    public function test_redirects_to_login_if_not_authenticated()
    {
        $response = $this->get('/dummy');

        $response->assertRedirect(route('login'));
    }
}
