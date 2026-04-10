<?php

namespace Tests\Feature;

use App\Constants\CacheKeys;
use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PriceApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Clear cache before each test
        Cache::flush();
    }

    /**
     * Test GET /api/prices returns all current prices
     */
    public function test_get_prices_returns_all_current_prices(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'price_change' => 0.50,
            'status' => 'UP',
            'effective_date' => today(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices');
        
        // Assert response
        $response->assertStatus(200);
        $response->assertJsonCount(1);
        $response->assertJsonFragment([
            'provider' => 'PTT',
            'type' => 'Gasohol 95',
            'price' => 35.50,
            'change' => 0.50,
            'status' => 'UP',
        ]);
    }

    /**
     * Test GET /api/prices returns cached data on second request
     */
    public function test_get_prices_returns_cached_data(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'price_change' => 0.50,
            'status' => 'UP',
            'effective_date' => today(),
        ]);
        
        // First request - populates cache
        $response1 = $this->getJson('/api/prices');
        $response1->assertStatus(200);
        
        // Verify cache was set
        $this->assertTrue(Cache::has(CacheKeys::PRICES_CURRENT));
        
        // Delete the price from database
        PriceLog::truncate();
        
        // Second request - should return cached data
        $response2 = $this->getJson('/api/prices');
        $response2->assertStatus(200);
        $response2->assertJsonCount(1);
        $response2->assertJsonFragment([
            'provider' => 'PTT',
            'type' => 'Gasohol 95',
            'price' => 35.50,
        ]);
    }

    /**
     * Test GET /api/prices returns empty array when no prices exist
     */
    public function test_get_prices_returns_empty_array_when_no_prices(): void
    {
        $response = $this->getJson('/api/prices');
        
        $response->assertStatus(200);
        $response->assertJson([]);
    }

    /**
     * Test GET /api/prices returns multiple prices for different providers and types
     */
    public function test_get_prices_returns_multiple_prices(): void
    {
        // Create test data
        $ptt = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $bangchak = OilProvider::factory()->create(['name' => 'Bangchak', 'slug' => 'bangchak']);
        $gasohol95 = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        $gasohol91 = OilType::factory()->create(['name' => 'Gasohol 91', 'slug' => 'gasohol-91']);
        
        PriceLog::factory()->create([
            'provider_id' => $ptt->id,
            'type_id' => $gasohol95->id,
            'price' => 35.50,
            'price_change' => 0.50,
            'status' => 'UP',
            'effective_date' => today(),
        ]);
        
        PriceLog::factory()->create([
            'provider_id' => $ptt->id,
            'type_id' => $gasohol91->id,
            'price' => 32.50,
            'price_change' => -0.25,
            'status' => 'DOWN',
            'effective_date' => today(),
        ]);
        
        PriceLog::factory()->create([
            'provider_id' => $bangchak->id,
            'type_id' => $gasohol95->id,
            'price' => 35.75,
            'price_change' => 0.00,
            'status' => 'STABLE',
            'effective_date' => today(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices');
        
        // Assert response
        $response->assertStatus(200);
        $response->assertJsonCount(3);
    }

    /**
     * Test GET /api/prices only returns today's prices
     */
    public function test_get_prices_only_returns_todays_prices(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'PTT']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95']);
        
        // Today's price
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'effective_date' => today(),
        ]);
        
        // Yesterday's price
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.00,
            'effective_date' => today()->subDay(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices');
        
        // Assert only today's price is returned
        $response->assertStatus(200);
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['price' => 35.50]);
    }

    /**
     * Test GET /api/prices includes provider and type relationships
     */
    public function test_get_prices_includes_provider_and_type_data(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'Shell']);
        $type = OilType::factory()->create(['name' => 'E20']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 33.50,
            'effective_date' => today(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices');
        
        // Assert response includes provider and type data
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'provider' => 'Shell',
            'provider_id' => $provider->id,
            'type' => 'E20',
            'type_id' => $type->id,
        ]);
    }

    /**
     * Test GET /api/prices handles null price_change
     */
    public function test_get_prices_handles_null_price_change(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'Esso']);
        $type = OilType::factory()->create(['name' => 'Diesel B7']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 28.50,
            'price_change' => null,
            'status' => 'INITIAL',
            'effective_date' => today(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices');
        
        // Assert response
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'change' => null,
            'status' => 'INITIAL',
        ]);
    }

    /**
     * Test GET /api/prices respects rate limiting
     */
    public function test_get_prices_respects_rate_limiting(): void
    {
        // Make 101 requests (limit is 100 per minute)
        for ($i = 0; $i < 101; $i++) {
            $response = $this->getJson('/api/prices');
            
            if ($i < 100) {
                $response->assertStatus(200);
            } else {
                // 101st request should be rate limited
                $response->assertStatus(429);
            }
        }
    }

    /**
     * Test GET /api/prices/{provider}/{type} returns specific price
     */
    public function test_get_specific_price_returns_correct_data(): void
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
        
        // Make request
        $response = $this->getJson('/api/prices/ptt/gasohol-95');
        
        // Assert response
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'provider' => 'PTT',
            'type' => 'Gasohol 95',
            'price' => 35.50,
            'change' => 0.50,
            'status' => 'UP',
        ]);
    }

    /**
     * Test GET /api/prices/{provider}/{type} returns 404 for non-existent provider
     */
    public function test_get_specific_price_returns_404_for_invalid_provider(): void
    {
        $response = $this->getJson('/api/prices/invalid-provider/gasohol-95');
        
        $response->assertStatus(404);
        $response->assertJsonFragment([
            'message' => 'Price not found for the specified provider and type',
        ]);
    }

    /**
     * Test GET /api/prices/{provider}/{type} returns 404 for non-existent type
     */
    public function test_get_specific_price_returns_404_for_invalid_type(): void
    {
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        
        $response = $this->getJson('/api/prices/ptt/invalid-type');
        
        $response->assertStatus(404);
        $response->assertJsonFragment([
            'message' => 'Price not found for the specified provider and type',
        ]);
    }

    /**
     * Test GET /api/prices/{provider}/{type} uses caching
     */
    public function test_get_specific_price_uses_caching(): void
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
        
        // First request - populates cache
        $response1 = $this->getJson('/api/prices/ptt/gasohol-95');
        $response1->assertStatus(200);
        
        // Verify cache was set
        $cacheKey = 'prices:ptt:gasohol-95';
        $this->assertTrue(Cache::has($cacheKey));
        
        // Delete the price from database
        PriceLog::truncate();
        
        // Second request - should return cached data
        $response2 = $this->getJson('/api/prices/ptt/gasohol-95');
        $response2->assertStatus(200);
        $response2->assertJsonFragment([
            'provider' => 'PTT',
            'type' => 'Gasohol 95',
            'price' => 35.50,
        ]);
    }

    /**
     * Test GET /api/prices/{provider}/{type} returns null price_change for INITIAL status
     */
    public function test_get_specific_price_handles_null_price_change(): void
    {
        // Create test data
        $provider = OilProvider::factory()->create(['name' => 'Shell', 'slug' => 'shell']);
        $type = OilType::factory()->create(['name' => 'E20', 'slug' => 'e20']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 33.50,
            'price_change' => null,
            'status' => 'INITIAL',
            'effective_date' => today(),
        ]);
        
        // Make request
        $response = $this->getJson('/api/prices/shell/e20');
        
        // Assert response
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'change' => null,
            'status' => 'INITIAL',
        ]);
    }

    /**
     * Test GET /api/prices/{provider}/{type} respects rate limiting
     */
    public function test_get_specific_price_respects_rate_limiting(): void
    {
        $provider = OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        $type = OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        
        PriceLog::factory()->create([
            'provider_id' => $provider->id,
            'type_id' => $type->id,
            'price' => 35.50,
            'effective_date' => today(),
        ]);
        
        // Make 101 requests (limit is 100 per minute)
        for ($i = 0; $i < 101; $i++) {
            $response = $this->getJson('/api/prices/ptt/gasohol-95');
            
            if ($i < 100) {
                $response->assertStatus(200);
            } else {
                // 101st request should be rate limited
                $response->assertStatus(429);
            }
        }
    }
}
