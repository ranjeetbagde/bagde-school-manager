<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_email()
    {
        $user = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@bagdeschool.in',
            'username' => 'testadmin',
            'password' => Hash::make('Secret123!'),
            'user_type' => 'admin',
            'code' => 'ADM001',
        ]);

        $response = $this->post('/login', [
            'identity' => 'admin@bagdeschool.in',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);

        // Verify Audit Log recorded login
        $this->assertTrue(AuditLog::where('event', 'user_login')->where('actor_id', $user->id)->exists());
    }

    public function test_user_can_login_with_valid_username()
    {
        $user = User::create([
            'name' => 'Test Teacher',
            'email' => 'teacher@bagdeschool.in',
            'username' => 'teacher_ravi',
            'password' => Hash::make('Secret123!'),
            'user_type' => 'teacher',
            'code' => 'TCH001',
        ]);

        $response = $this->post('/login', [
            'identity' => 'teacher_ravi',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@bagdeschool.in',
            'username' => 'student_rahul',
            'password' => Hash::make('CorrectPassword'),
            'user_type' => 'student',
            'code' => 'STU001',
        ]);

        $response = $this->from('/login')->post('/login', [
            'identity' => 'student_rahul',
            'password' => 'WrongPassword',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_logout_invalidates_session_and_clears_auth()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@bagdeschool.in',
            'username' => 'testuser',
            'password' => Hash::make('Password123'),
            'user_type' => 'admin',
            'code' => 'USR001',
        ]);

        $this->actingAs($user);
        $this->assertAuthenticated();

        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();

        // Verify Audit Log recorded logout
        $this->assertTrue(AuditLog::where('event', 'user_logout')->where('actor_id', $user->id)->exists());
    }

    public function test_login_rate_limiting_locks_out_after_too_many_attempts()
    {
        $user = User::create([
            'name' => 'Target User',
            'email' => 'target@bagdeschool.in',
            'username' => 'targetuser',
            'password' => Hash::make('TargetPassword'),
            'user_type' => 'teacher',
            'code' => 'TGT001',
        ]);

        // Attempt 5 failed logins
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'identity' => 'target@bagdeschool.in',
                'password' => 'BadPassword' . $i,
            ]);
        }

        // 6th attempt should be locked out / throttled
        $response = $this->post('/login', [
            'identity' => 'target@bagdeschool.in',
            'password' => 'TargetPassword',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_password_reset_link_can_be_requested()
    {
        \Illuminate\Support\Facades\Notification::fake();

        $user = User::create([
            'name' => 'Reset Target',
            'email' => 'resetme@bagdeschool.in',
            'username' => 'resetuser',
            'password' => Hash::make('OldPassword'),
            'user_type' => 'teacher',
            'code' => 'RST001',
        ]);

        $response = $this->post('/password/email', [
            'email' => 'resetme@bagdeschool.in',
        ]);

        $response->assertSessionHas('status');
        \Illuminate\Support\Facades\Notification::assertSentTo(
            $user,
            \Illuminate\Auth\Notifications\ResetPassword::class
        );
    }

    public function test_public_registration_is_disabled()
    {
        $response = $this->get('/register');
        $response->assertStatus(404);

        $postResponse = $this->post('/register', [
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $postResponse->assertStatus(404);
    }
}
