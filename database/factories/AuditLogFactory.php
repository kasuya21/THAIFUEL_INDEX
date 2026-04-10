<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => $this->faker->randomElement(['create', 'update', 'delete']),
            'model_type' => 'PriceLog',
            'model_id' => $this->faker->numberBetween(1, 100),
            'old_values' => json_encode(['price' => 35.50]),
            'new_values' => json_encode(['price' => 36.50]),
            'ip_address' => $this->faker->ipv4(),
            'created_at' => now(),
        ];
    }
}
