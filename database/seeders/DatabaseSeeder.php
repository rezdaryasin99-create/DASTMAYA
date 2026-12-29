<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * The order matters: properties need an agent, an area and features, and buyers need areas.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(AreaSeeder::class);
        $this->call(FeatureSeeder::class);
        $this->call(PropertySeeder::class);
        $this->call(BuyerRequestSeeder::class);
    }
}
