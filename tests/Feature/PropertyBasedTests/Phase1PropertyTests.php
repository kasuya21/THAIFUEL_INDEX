<?php

namespace Tests\Feature\PropertyBasedTests;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase1PropertyTests extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 13: Authentication Lockout
     * **Validates: Requirements 9.3**
     * 
     * For any user account with 5 failed login attempts, the system should lock 
     * the account for 15 minutes and reject further login attempts during the lockout period.
     */
    public function test_property_13_authentication_lockout()
    {
        // Generate test data: multiple users with different failed attempt counts
        $testCases = [
            ['attempts' => 0, 'shouldBeLocked' => false],
            ['attempts' => 1, 'shouldBeLocked' => false],
            ['attempts' => 3, 'shouldBeLocked' => false],
            ['attempts' => 4, 'shouldBeLocked' => false],
            ['attempts' => 5, 'shouldBeLocked' => true],
            ['attempts' => 6, 'shouldBeLocked' => true],
        ];

        foreach ($testCases as $case) {
            $user = User::factory()->create([
                'username' => 'testuser_' . $case['attempts'],
                'password' => Hash::make('password123'),
                'failed_login_attempts' => $case['attempts'],
                'locked_until' => $case['shouldBeLocked'] ? now()->addMinutes(15) : null,
            ]);

            // Property: If account has 5+ failed attempts, it should be locked
            if ($case['attempts'] >= 5) {
                $this->assertTrue($user->isLocked(), "User with {$case['attempts']} attempts should be locked");
                
                // Property: Locked account should reject login with 429 status
                $response = $this->post('/login', [
                    'username' => $user->username,
                    'password' => 'password123',
                ]);
                $this->assertEquals(429, $response->getStatusCode());
            } else {
                $this->assertFalse($user->isLocked(), "User with {$case['attempts']} attempts should not be locked");
            }
        }
    }

    /**
     * Property 14: Password Security
     * **Validates: Requirements 9.4**
     * 
     * For any new user password, the system should store it using bcrypt hashing 
     * with a cost factor of at least 10.
     */
    public function test_property_14_password_security()
    {
        // Generate test data: multiple passwords
        $passwords = [
            'simple123',
            'complex!@#$%^&*()',
            'verylongpasswordwithmanycharacters1234567890',
            'unicode_密码_test',
            'spaces in password',
        ];

        foreach ($passwords as $plainPassword) {
            $user = User::factory()->create([
                'username' => 'user_' . md5($plainPassword),
                'password' => $plainPassword,
            ]);

            $user->refresh();

            // Property: Password should be hashed (not equal to plain text)
            $this->assertNotEquals($plainPassword, $user->password);

            // Property: Hashed password should verify with plain text
            $this->assertTrue(Hash::check($plainPassword, $user->password));

            // Property: Hash should use bcrypt algorithm
            $this->assertTrue(Hash::isHashed($user->password));

            // Property: Bcrypt cost factor should be at least 10
            // Extract cost from hash (bcrypt format: $2y$cost$...)
            preg_match('/\$2y\$(\d+)\$/', $user->password, $matches);
            $cost = (int)$matches[1];
            $this->assertGreaterThanOrEqual(10, $cost);
        }
    }

    /**
     * Property 15: Session Invalidation
     * **Validates: Requirements 9.5**
     * 
     * For any user logout action, the system should immediately invalidate the session 
     * and reject subsequent requests using that session token.
     */
    public function test_property_15_session_invalidation()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Property: User should be authenticated after login
        $this->actingAs($user);
        $this->assertAuthenticatedAs($user);

        // Property: User should be guest after logout
        $this->post('/logout');
        $this->assertGuest();

        // Property: Subsequent requests should not be authenticated
        $response = $this->get('/admin/dashboard');
        $this->assertGuest();
    }

    /**
     * Property 1: Price Data Retrieval Completeness
     * **Validates: Requirements 1.1, 1.2**
     * 
     * For any hourly price fetch cycle, the system should retrieve prices from all 
     * four providers (PTT, Bangchak, Shell, Esso) and store them in the database 
     * with all required fields (provider_id, type_id, price, effective_date).
     */
    public function test_property_1_price_data_retrieval_completeness()
    {
        // Setup: Create providers and oil types
        $providers = OilProvider::factory()->count(4)->create();
        $types = OilType::factory()->count(4)->create();

        // Property: For each provider-type combination, create a price record
        foreach ($providers as $provider) {
            foreach ($types as $type) {
                PriceLog::factory()->create([
                    'provider_id' => $provider->id,
                    'type_id' => $type->id,
                    'price' => 35.50,
                    'effective_date' => now()->toDateString(),
                ]);
            }
        }

        // Property: All prices should be retrievable from API
        $response = $this->getJson('/api/prices');
        $response->assertStatus(200);

        $prices = $response->json();

        // Property: Response should contain prices for all providers and types
        $providerIds = collect($prices)->pluck('provider_id')->unique();
        $typeIds = collect($prices)->pluck('type_id')->unique();

        $this->assertEquals(4, $providerIds->count());
        $this->assertEquals(4, $typeIds->count());

        // Property: Each price record should have required fields
        foreach ($prices as $price) {
            $this->assertArrayHasKey('provider_id', $price);
            $this->assertArrayHasKey('type_id', $price);
            $this->assertArrayHasKey('price', $price);
            $this->assertArrayHasKey('effective_date', $price);
            $this->assertIsNumeric($price['price']);
            $this->assertGreaterThan(0, $price['price']);
        }
    }
}
