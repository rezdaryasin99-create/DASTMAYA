<?php

namespace Tests\Feature;

use App\Models\Feature;
use Database\Seeders\FeatureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_feature_is_added_and_nothing_is_doubled(): void
    {
        Feature::create(['name' => 'Garden']);

        $this->seed(FeatureSeeder::class);
        $this->seed(FeatureSeeder::class);

        $this->assertSame(1, Feature::where('name', 'Garden')->count());
        $this->assertSame(1, Feature::where('name', 'Near a mosque')->count());
    }
}
