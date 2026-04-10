<?php

namespace Database\Factories;

use App\Models\NotificationSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NotificationSubscription>
 */
class NotificationSubscriptionFactory extends Factory
{
    protected $model = NotificationSubscription::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_identifier' => $this->faker->uuid(),
            'channel' => $this->faker->randomElement(['line', 'email']),
            'channel_value' => $this->faker->email(),
            'is_active' => true,
        ];
    }
}
