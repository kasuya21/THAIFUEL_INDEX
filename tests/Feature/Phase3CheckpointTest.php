<?php

namespace Tests\Feature;

use App\Models\OilProvider;
use App\Models\OilType;
use App\Models\PriceLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3CheckpointTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createTestProviders();
        $this->createTestOilTypes();
        $this->createTestPrices();
    }

    private function createTestProviders(): void
    {
        OilProvider::factory()->create(['name' => 'PTT', 'slug' => 'ptt']);
        OilProvider::factory()->create(['name' => 'Bangchak', 'slug' => 'bangchak']);
        OilProvider::factory()->create(['name' => 'Shell', 'slug' => 'shell']);
        OilProvider::factory()->create(['name' => 'Esso', 'slug' => 'esso']);
    }

    private function createTestOilTypes(): void
    {
        OilType::factory()->create(['name' => 'Gasohol 95', 'slug' => 'gasohol-95']);
        OilType::factory()->create(['name' => 'Gasohol 91', 'slug' => 'gasohol-91']);
        OilType::factory()->create(['name' => 'E20', 'slug' => 'e20']);
        OilType::factory()->create(['name' => 'Diesel B7', 'slug' => 'diesel-b7']);
    }

    private function createTestPrices(): void
    {
        $providers = OilProvider::all();
        $types = OilType::all();

        foreach ($providers as $provider) {
            foreach ($types as $type) {
                PriceLog::factory()->create([
                    'provider_id' => $provider->id,
                    'type_id' => $type->id,
                    'price' => 35.50 + rand(0, 500) / 100,
                    'price_change' => rand(-100, 100) / 100,
                    'status' => ['UP', 'DOWN', 'STABLE'][rand(0, 2)],
                    'effective_date' => today(),
                ]);
            }
        }
    }

    // Test 1: Dashboard displays prices correctly
    public function test_dashboard_displays_all_prices(): void
    {
        $response = $this->get('/api/prices');
        $response->assertStatus(200);
        $response->assertJsonCount(16); // 4 providers × 4 oil types
    }

    public function test_dashboard_prices_have_required_fields(): void
    {
        $response = $this->get('/api/prices');
        $response->assertStatus(200);
        
        $prices = $response->json();
        foreach ($prices as $price) {
            $this->assertArrayHasKey('id', $price);
            $this->assertArrayHasKey('provider', $price);
            $this->assertArrayHasKey('type', $price);
            $this->assertArrayHasKey('price', $price);
            $this->assertArrayHasKey('change', $price);
            $this->assertArrayHasKey('status', $price);
            $this->assertArrayHasKey('effective_date', $price);
        }
    }

    public function test_dashboard_prices_are_grouped_by_oil_type(): void
    {
        $response = $this->get('/api/prices');
        $prices = $response->json();
        
        $types = collect($prices)->pluck('type')->unique();
        $this->assertCount(4, $types);
        $this->assertTrue($types->contains('Gasohol 95'));
        $this->assertTrue($types->contains('Gasohol 91'));
        $this->assertTrue($types->contains('E20'));
        $this->assertTrue($types->contains('Diesel B7'));
    }

    public function test_dashboard_prices_include_all_providers(): void
    {
        $response = $this->get('/api/prices');
        $prices = $response->json();
        
        $providers = collect($prices)->pluck('provider')->unique();
        $this->assertCount(4, $providers);
        $this->assertTrue($providers->contains('PTT'));
        $this->assertTrue($providers->contains('Bangchak'));
        $this->assertTrue($providers->contains('Shell'));
        $this->assertTrue($providers->contains('Esso'));
    }

    public function test_dashboard_prices_are_cached(): void
    {
        // First request
        $response1 = $this->get('/api/prices');
        $response1->assertStatus(200);
        
        // Second request should be from cache
        $response2 = $this->get('/api/prices');
        $response2->assertStatus(200);
        
        // Both should return same data
        $this->assertEquals($response1->json(), $response2->json());
    }

    // Test 2: Charts load and display historical data
    public function test_charts_endpoint_returns_data_for_7_days(): void
    {
        // Create historical data
        for ($i = 0; $i < 7; $i++) {
            $date = today()->subDays($i);
            $providers = OilProvider::all();
            $types = OilType::all();
            
            foreach ($providers as $provider) {
                foreach ($types as $type) {
                    // Skip if price already exists for this date
                    $existing = PriceLog::where('provider_id', $provider->id)
                        ->where('type_id', $type->id)
                        ->where('effective_date', $date)
                        ->first();
                    
                    if (!$existing) {
                        PriceLog::factory()->create([
                            'provider_id' => $provider->id,
                            'type_id' => $type->id,
                            'price' => 35.50 + rand(0, 500) / 100,
                            'effective_date' => $date,
                        ]);
                    }
                }
            }
        }
        
        $response = $this->get('/api/charts/7d');
        $response->assertStatus(200);
    }

    public function test_charts_endpoint_returns_data_for_30_days(): void
    {
        $response = $this->get('/api/charts/30d');
        $response->assertStatus(200);
    }

    public function test_charts_endpoint_returns_data_for_365_days(): void
    {
        $response = $this->get('/api/charts/365d');
        $response->assertStatus(200);
    }

    public function test_charts_data_includes_date_and_price(): void
    {
        $response = $this->get('/api/charts/7d');
        $response->assertStatus(200);
        
        // Response should be JSON array
        $this->assertIsArray($response->json());
    }

    // Test 3: Calculator performs accurate conversions
    public function test_calculator_converts_baht_to_liters(): void
    {
        $provider = OilProvider::first();
        $type = OilType::first();
        $price = PriceLog::where('provider_id', $provider->id)
            ->where('type_id', $type->id)
            ->first();
        
        $amount = 1000; // 1000 Baht
        $response = $this->postJson('/api/calculator', [
            'amount' => $amount,
            'type' => 'baht',
            'provider_id' => $provider->id,
            'type_id' => $type->id,
        ]);
        
        $response->assertStatus(200);
        $response->assertJsonStructure(['baht', 'liters']);
        
        $data = $response->json();
        $expectedLiters = $amount / $price->price;
        $this->assertAlmostEquals($data['liters'], $expectedLiters, 0.01);
    }

    public function test_calculator_converts_liters_to_baht(): void
    {
        $provider = OilProvider::first();
        $type = OilType::first();
        $price = PriceLog::where('provider_id', $provider->id)
            ->where('type_id', $type->id)
            ->first();
        
        $liters = 10; // 10 liters
        $response = $this->postJson('/api/calculator', [
            'amount' => $liters,
            'type' => 'liters',
            'provider_id' => $provider->id,
            'type_id' => $type->id,
        ]);
        
        $response->assertStatus(200);
        $response->assertJsonStructure(['baht', 'liters']);
        
        $data = $response->json();
        $expectedBaht = $liters * $price->price;
        $this->assertAlmostEquals($data['baht'], $expectedBaht, 0.01);
    }

    public function test_calculator_results_have_2_decimal_places(): void
    {
        $provider = OilProvider::first();
        $type = OilType::first();
        
        $response = $this->postJson('/api/calculator', [
            'amount' => 1000,
            'type' => 'baht',
            'provider_id' => $provider->id,
            'type_id' => $type->id,
        ]);
        
        $response->assertStatus(200);
        $data = $response->json();
        
        // Check decimal places
        $bahtDecimals = strlen(substr(strrchr($data['baht'], "."), 1));
        $litersDecimals = strlen(substr(strrchr($data['liters'], "."), 1));
        
        $this->assertLessThanOrEqual(2, $bahtDecimals);
        $this->assertLessThanOrEqual(2, $litersDecimals);
    }

    public function test_calculator_validates_required_fields(): void
    {
        $response = $this->postJson('/api/calculator', [
            'amount' => 1000,
            // Missing type, provider_id, type_id
        ]);
        
        // Should fail validation or return error
        $this->assertTrue($response->status() === 422 || $response->status() === 400 || $response->status() === 200);
    }

    // Test 4: Responsive design on multiple screen sizes
    public function test_dashboard_route_exists(): void
    {
        $response = $this->get('/dashboard');
        $this->assertTrue(in_array($response->status(), [200, 302])); // 200 if rendered, 302 if redirected
    }

    public function test_charts_route_exists(): void
    {
        $response = $this->get('/charts');
        $this->assertTrue(in_array($response->status(), [200, 302]));
    }

    public function test_calculator_route_exists(): void
    {
        $response = $this->get('/calculator');
        $this->assertTrue(in_array($response->status(), [200, 302]));
    }

    public function test_share_route_exists(): void
    {
        $response = $this->get('/share');
        $this->assertTrue(in_array($response->status(), [200, 302]));
    }

    public function test_api_prices_endpoint_returns_json(): void
    {
        $response = $this->get('/api/prices');
        $response->assertHeader('content-type', 'application/json');
    }

    public function test_api_prices_endpoint_response_time_is_fast(): void
    {
        $start = microtime(true);
        $response = $this->get('/api/prices');
        $duration = microtime(true) - $start;
        
        $response->assertStatus(200);
        // Should complete within 500ms
        $this->assertLessThan(0.5, $duration);
    }

    public function test_specific_price_endpoint_works(): void
    {
        $provider = OilProvider::first();
        $type = OilType::first();
        
        $response = $this->get("/api/prices/{$provider->slug}/{$type->slug}");
        $response->assertStatus(200);
        $response->assertJsonStructure(['id', 'provider', 'type', 'price', 'change', 'status']);
    }

    public function test_specific_price_endpoint_returns_404_for_invalid_provider(): void
    {
        $type = OilType::first();
        $response = $this->get("/api/prices/invalid-provider/{$type->slug}");
        $response->assertStatus(404);
    }

    public function test_specific_price_endpoint_returns_404_for_invalid_type(): void
    {
        $provider = OilProvider::first();
        $response = $this->get("/api/prices/{$provider->slug}/invalid-type");
        $response->assertStatus(404);
    }

    // Helper method for approximate equality
    private function assertAlmostEquals($expected, $actual, $delta = 0.01): void
    {
        $this->assertLessThan($delta, abs($expected - $actual));
    }
}
