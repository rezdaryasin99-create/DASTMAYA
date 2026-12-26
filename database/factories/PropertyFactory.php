<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\Owner;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'agent_id' => User::factory()->agent(),
            'area_id' => Area::factory(),
            'owner_id' => Owner::factory(),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(Property::TYPES),
            'address' => fake()->streetAddress(),
            'price' => fake()->numberBetween(20, 500) * 1000,
            // Land has no rooms, so look at the type first.
            'bedrooms' => fn (array $data) => $data['type'] === 'house' ? fake()->numberBetween(2, 6) : null,
            'bathrooms' => fn (array $data) => $data['type'] === 'house' ? fake()->numberBetween(1, 4) : null,
            'size_m2' => fake()->numberBetween(4, 24) * 25,
            'status' => 'available',
        ];
    }
}
