<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Feature;
use App\Models\Owner;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PropertySeeder extends Seeder
{
    /**
     * Every owner, price and property here is invented.
     */
    public function run(): void
    {
        $areas = collect([
            ['32 Park', '32 پارک', '32 بارك'],
            ['Ankawa', 'عەنکاوە', 'عنكاوا'],
            ['Bakhtiari', 'بەختیاری', 'بختياري'],
            ['Gulan', 'گوڵان', 'كولان'],
            ['Kasnazan', 'کەسنەزان', 'كسنزان'],
        ])->map(fn ($names) => Area::create([
            'name' => $names[0], 'name_ku' => $names[1], 'name_ar' => $names[2],
        ]));

        $features = collect(['Corner', 'Wide street', 'Garage', 'Garden', 'Near a school', 'Near a park'])
            ->map(fn ($name) => Feature::create(['name' => $name]));

        $owners = Owner::factory(8)->create();
        $agent = User::where('email', 'agent@example.com')->first();
        $statuses = [
            ...array_fill(0, 15, 'available'),
            ...array_fill(0, 5, 'offered'),
            ...array_fill(0, 3, 'sold'),
        ];

        foreach ($statuses as $number => $status) {
            $area = $areas->random();
            $type = $number % 2 === 0 ? 'house' : 'land';
            $size = fake()->numberBetween(4, 16) * 25;
            $pricePerMeter = $type === 'land' ? fake()->numberBetween(3, 6) * 100 : fake()->numberBetween(6, 9) * 100;

            $property = Property::factory()->for($agent, 'agent')->create([
                'type' => $type,
                'area_id' => $area->id,
                'owner_id' => $owners->random()->id,
                'size_m2' => $size,
                'price' => $size * $pricePerMeter,
                'description' => $type === 'land'
                    ? 'زەوییەکی تەخت، ئامادەیە بۆ دروستکردن. ئەمە داتای نموونەیە.'
                    : 'خانووی خێزانی، چێشتخانە و ژووری میوانی هەیە. ئەمە داتای نموونەیە.',
                'status' => $status,
            ]);

            // Land has no garage or garden.
            $choices = $type === 'land' ? $features->whereNotIn('name', ['Garage', 'Garden']) : $features;
            $property->features()->attach($choices->random(2));

            // Free sample photos. The names of the photographers are in config/photos.php.
            $photos = $type === 'land'
                ? ['land-'.(intdiv($number, 2) % 9 + 1)]
                : ['house-'.(intdiv($number, 2) % 10 + 1), 'room-'.(($number + 6) % 10 + 1), 'room-'.(($number + 7) % 10 + 1)];

            foreach ($photos as $photo) {
                Storage::disk('public')->put("sample/$photo.jpg", file_get_contents(database_path("seeders/photos/$photo.jpg")));
                $property->images()->create(['path' => "sample/$photo.jpg"]);
            }
        }

        // Two old offers, so the "Ask the owner" list is not empty.
        Property::whereIn('status', ['offered', 'available'])->oldest('id')->take(2)
            ->update(['checked_at' => now()->subDays(45)]);
    }
}
