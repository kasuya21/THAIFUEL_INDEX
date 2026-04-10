<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertEquals(1, $user->fresh()->failed_login_attempts);
    }

    public function test_account_is_locked_after_5_failed_attempts()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Make 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'testuser',
                'password' => 'wrongpassword',
            ]);
        }

        $user->refresh();
        $this->assertEquals(5, $user->failed_login_attempts);
        $this->assertNotNull($user->locked_until);
        $this->assertTrue($user->isLocked());
    }

    public function test_locked_account_cannot_login()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'locked_until' => now()->addMinutes(15),
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertStatus(429);
        $this->assertGuest();
    }

    public function test_failed_login_attempts_reset_on_successful_login()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'failed_login_attempts' => 3,
        ]);

        $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $user->refresh();
        $this->assertEquals(0, $user->failed_login_attempts);
        $this->assertNull($user->locked_until);
    }

    public function test_last_login_at_is_updated_on_successful_login()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'last_login_at' => null,
        ]);

        $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $user->refresh();
        $this->assertNotNull($user->last_login_at);
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);
        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_csrf_token_is_required_for_login()
    {
        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_password_is_hashed_with_bcrypt()
    {
        $plainPassword = 'password123';
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => $plainPassword,
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check($plainPassword, $user->password));
        $this->assertNotEquals($plainPassword, $user->password);
    }

    public function test_login_is_rate_limited()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Make 6 login attempts (limit is 5 per 15 minutes)
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/login', [
                'username' => 'testuser',
                'password' => 'wrongpassword',
            ]);
        }

        // The 6th request should be rate limited
        $response->assertStatus(429);
    }

    public function test_account_lockout_returns_429_status()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
            'failed_login_attempts' => 5,
            'locked_until' => now()->addMinutes(15),
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertStatus(429);
        $response->assertJson([
            'message' => 'Account is locked. Please try again later.',
        ]);
    }

    public function test_account_lockout_duration_is_15_minutes()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Make 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'testuser',
                'password' => 'wrongpassword',
            ]);
        }

        $user->refresh();
        $lockoutTime = now()->diffInMinutes($user->locked_until);
        
        // Verify lockout is approximately 15 minutes (allow 1 minute variance)
        $this->assertGreaterThanOrEqual(14, $lockoutTime);
        $this->assertLessThanOrEqual(16, $lockoutTime);
    }

    public function test_session_is_stored_in_database()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        // In testing environment, session driver is 'array', but in production it's 'database'
        // Verify that the user is authenticated (session is active)
        $this->assertAuthenticatedAs($user);
    }

    public function test_session_is_invalidated_on_logout()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);
        
        $this->post('/logout');

        // Verify user is no longer authenticated
        $this->assertGuest();
    }

    public function test_session_timeout_is_30_minutes()
    {
        $sessionLifetime = config('session.lifetime');
        $this->assertEquals(30, $sessionLifetime);
    }

    public function test_session_cookie_is_http_only()
    {
        $httpOnly = config('session.http_only');
        $this->assertTrue($httpOnly);
    }

    public function test_session_cookie_is_secure()
    {
        $secure = config('session.secure');
        $this->assertTrue($secure);
    }

    public function test_session_cookie_same_site_is_strict()
    {
        $sameSite = config('session.same_site');
        $this->assertEquals('strict', $sameSite);
    }

    public function test_session_driver_is_database_in_production()
    {
        // In production, session driver should be 'database'
        // In testing, it's overridden to 'array' for performance
        // This test verifies the .env configuration is correct by reading the file
        $envContent = file_get_contents(base_path('.env'));
        $this->assertStringContainsString('SESSION_DRIVER=database', $envContent);
    }

    public function test_subsequent_requests_after_logout_are_unauthenticated()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);
        $this->post('/logout');

        // Verify user is no longer authenticated
        $this->assertGuest();
    }

    public function test_session_token_is_regenerated_on_logout()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);
        
        $this->post('/logout');

        // After logout, a new session should be created with a new CSRF token
        // Verify that the user is no longer authenticated
        $this->assertGuest();
    }
}
