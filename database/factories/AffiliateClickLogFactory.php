<?php

namespace Database\Factories;

use App\Models\AffiliateClickLog;
use App\Models\AffiliateLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AffiliateClickLog>
 */
class AffiliateClickLogFactory extends Factory
{
    protected $model = AffiliateClickLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'affiliate_link_id' => AffiliateLink::factory(),
            'source_page' => $this->faker->randomElement(['/dashboard', '/calculator', '/charts', '/share']),
            'user_agent' => $this->faker->userAgent(),
            'ip_address' => $this->faker->ipv4(),
            'created_at' => now(),
        ];
    }
}
