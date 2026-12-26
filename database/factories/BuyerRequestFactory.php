<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuyerRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->numerify('0000 ### ####'),
            'type' => fake()->randomElement(Property::TYPES),
            'area_id' => Area::factory(),
            'min_size_m2' => fake()->numberBetween(1, 4) * 50,
            'max_price' => null,
        ];
    }
}
