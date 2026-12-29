<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    private const NAMES = [
        'Corner', 'Wide street', 'Garage', 'Garden', 'Near a school', 'Near a park', 'Near a mosque',
    ];

    /**
     * Add only the missing names. It is safe to run this again after a new name is added.
     */
    public function run(): void
    {
        foreach (self::NAMES as $name) {
            Feature::firstOrCreate(['name' => $name]);
        }
    }
}
