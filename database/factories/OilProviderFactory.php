<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OilProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['PTT', 'Bangchak', 'Shell', 'Esso'];
        $name = $this->faker->randomElement($names);
        
        return [
            'name' => $name,
            'slug' => strtolower($name),
            'logo_url' => 'https://example.com/logo/' . strtolower($name) . '.png',
            'website_url' => 'https://example.com/' . strtolower($name),
        ];
    }
}
