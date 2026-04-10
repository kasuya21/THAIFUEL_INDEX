<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OilTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['Gasohol 95', 'Gasohol 91', 'E20', 'Diesel B7'];
        $name = $this->faker->randomElement($names);
        
        return [
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'description' => 'Oil type: ' . $name,
            'display_order' => 0,
        ];
    }
}
