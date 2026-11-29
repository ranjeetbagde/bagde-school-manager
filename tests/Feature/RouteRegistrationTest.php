<?php

namespace Tests\Feature;

use Tests\TestCase;

class RouteRegistrationTest extends TestCase
{
    /**
     * Test public pages are accessible without authentication.
     */
    public function testPublicRoutesAreAccessible(): void
    {
        $this->get('/privacy-policy')->assertStatus(200);
        $this->get('/terms-of-use')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
    }

    /**
     * Test protected routes redirect unauthenticated users to login.
     */
    public function testProtectedRoutesRedirectToLogin(): void
    {
        $protectedRoutes = [
            '/',
            '/dashboard',
            '/students',
            '/classes',
            '/sections',
            '/subjects',
            '/exams',
            '/grades',
            '/timetables',
            '/payments',
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/login');
        }
    }
}
