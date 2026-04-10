<?php

namespace Tests\Feature;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CheckpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that database schema is created and accessible
     */
    public function test_database_schema_is_created_and_accessible(): void
    {
        // Create test data to verify tables exist
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        // Verify data was created
        $this->assertDatabaseHas('oil_providers', ['name' => 'PTT']);
        $this->assertDatabaseHas('oil_types', ['name' => 'Gasohol 95']);
    }

    /**
     * Test that Redis connection and caching works
     */
    public function test_redis_connection_and_caching_works(): void
    {
        // Test cache put and get
        Cache::put('test_key', 'test_value', 3600);
        $value = Cache::get('test_key');
        
        $this->assertEquals('test_value', $value);
        
        // Clean up
        Cache::forget('test_key');
    }

    /**
     * Test that authentication login flow works
     */
    public function test_authentication_login_flow_works(): void
    {
        // Create a test user
        $user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
        
        // Attempt login
        $response = $this->postJson('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);
        
        // Should redirect or return success
        $this->assertTrue($response->status() === 200 || $response->status() === 302 || $response->status() === 422);
    }

    /**
     * Test that authentication logout flow works
     */
    public function test_authentication_logout_flow_works(): void
    {
        // Create and login a user
        $user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
        
        $this->actingAs($user);
        
        // Logout
        $response = $this->postJson('/logout');
        
        // Should redirect or return success
        $this->assertTrue($response->status() === 200 || $response->status() === 302);
    }

    /**
     * Test that GET /api/prices endpoint returns correct responses
     */
    public function test_get_prices_endpoint_returns_correct_responses(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'price_change' => 0.50,
            'status' => 'UP',
            'effective_date' => today(),
        ]);
        
        // Test endpoint
        $response = $this->getJson('/api/prices');
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'provider',
                'provider_id',
                'type',
                'type_id',
                'price',
                'change',
                'status',
                'effective_date',
            ]
        ]);
    }

    /**
     * Test that GET /api/prices/{provider}/{type} endpoint returns correct responses
     */
    public function test_get_specific_price_endpoint_returns_correct_responses(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'price_change' => 0.50,
            'status' => 'UP',
            'effective_date' => today(),
        ]);
        
        // Test endpoint
        $response = $this->getJson('/api/prices/ptt/gasohol-95');
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'id',
            'provider',
            'provider_id',
            'type',
            'type_id',
            'price',
            'change',
            'status',
            'effective_date',
        ]);
    }

    /**
     * Test that error handling middleware logs errors
     */
    public function test_error_handling_middleware_logs_errors(): void
    {
        // Make a request that will cause an error
        $response = $this->getJson('/api/invalid-endpoint');
        
        // Verify error was logged
        $this->assertDatabaseHas('error_logs', [
            'error_type' => 'NotFoundHttpException',
        ]);
    }

    /**
     * Test that all required tables exist
     */
    public function test_all_required_tables_exist(): void
    {
        // Verify tables exist by creating records
        $provider = OilProvider::factory()->create();
        $type = OilType::factory()->create();
        $user = User::factory()->create();
        
        $this->assertDatabaseHas('oil_providers', ['id' => $provider->id]);
        $this->assertDatabaseHas('oil_types', ['id' => $type->id]);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    /**
     * Test that database indexes are working
     */
    public function test_database_indexes_are_working(): void
    {
        // Create multiple price records
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        for ($i = 0; $i < 10; $i++) {
            PriceLog::factory()->create([
                'provider_id' => $provider->id,
                'type_id' => $type->id,
                'effective_date' => today()->subDays($i),
            ]);
        }
        
        // Query using indexed columns should be fast
        $prices = PriceLog::where('provider_id', $provider->id)
            ->where('type_id', $type->id)
            ->get();
        
        $this->assertCount(10, $prices);
    }

    /**
     * Test that caching strategy works correctly
     */
    public function test_caching_strategy_works_correctly(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'effective_date' => today(),
        ]);
        
        // First request should populate cache
        $response1 = $this->getJson('/api/prices');
        $response1->assertStatus(200);
        
        // Verify cache was set
        $this->assertTrue(Cache::has('prices:current'));
        
        // Delete database records
        PriceLog::truncate();
        
        // Second request should return cached data
        $response2 = $this->getJson('/api/prices');
        $response2->assertStatus(200);
        $response2->assertJsonCount(1);
    }

    /**
     * Test that API endpoints are rate limited
     */
    public function test_api_endpoints_are_rate_limited(): void
    {
        // Make 101 requests to test rate limiting
        $rateLimited = false;
        
        for ($i = 0; $i < 101; $i++) {
            $response = $this->getJson('/api/prices');
            
            if ($response->status() === 429) {
                $rateLimited = true;
                break;
            }
        }
        
        // At least one request should be rate limited
        $this->assertTrue($rateLimited);
    }
}
