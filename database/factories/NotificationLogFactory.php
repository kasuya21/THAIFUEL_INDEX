<?php

namespace Database\Factories;

use App\Models\NotificationLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NotificationLog>
 */
class NotificationLogFactory extends Factory
{
    protected $model = NotificationLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subscription_id' => null,
            'channel' => $this->faker->randomElement(['line', 'email']),
            'recipient' => $this->faker->email(),
            'message' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['sent', 'failed', 'pending']),
            'retry_count' => 0,
        ];
    }
}
