<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testGuestIsRedirectedToLogin()
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function testPublicRouteIsAccessible()
    {
        $response = $this->get('/privacy-policy');
        $response->assertStatus(200);
    }
}
