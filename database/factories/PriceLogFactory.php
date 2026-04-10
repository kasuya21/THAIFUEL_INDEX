<?php

namespace Database\Factories;

use App\Models\OilProvider;
use App\Models\OilType;
use Illuminate\Database\Eloquent\Factories\Factory;

class PriceLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['UP', 'DOWN', 'STABLE', 'INITIAL'];
        $status = $this->faker->randomElement($statuses);
        
        $priceChange = match ($status) {
            'UP' => $this->faker->randomFloat(2, 0.01, 2.00),
            'DOWN' => $this->faker->randomFloat(2, -2.00, -0.01),
            'STABLE' => 0.00,
            'INITIAL' => null,
        };
        
        return [
            'provider_id' => OilProvider::factory(),
            'type_id' => OilType::factory(),
            'price' => $this->faker->randomFloat(2, 25.00, 40.00),
            'price_change' => $priceChange,
            'status' => $status,
            'effective_date' => today(),
            'is_tomorrow' => false,
        ];
    }
}
