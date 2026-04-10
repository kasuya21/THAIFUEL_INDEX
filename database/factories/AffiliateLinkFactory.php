<?php

namespace Database\Factories;

use App\Models\AffiliateLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AffiliateLink>
 */
class AffiliateLinkFactory extends Factory
{
    protected $model = AffiliateLink::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_name' => $this->faker->company(),
            'category' => $this->faker->randomElement(['automotive', 'engine-oil', 'car-insurance']),
            'title' => $this->faker->sentence(),
            'url' => $this->faker->url(),
            'tracking_id' => $this->faker->uuid(),
            'is_active' => true,
        ];
    }
}
