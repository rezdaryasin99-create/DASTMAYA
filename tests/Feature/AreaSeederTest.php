<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\BuyerRequest;
use App\Models\Property;
use Database\Seeders\AreaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreaSeederTest extends TestCase
{
    use RefreshDatabase;

    private const NAMES = ['32 Park', 'Bakhtyari', 'Baxumnara', 'Turaq'];

    public function test_an_empty_site_gets_the_four_areas(): void
    {
        $this->seed(AreaSeeder::class);
        $this->seed(AreaSeeder::class);

        $this->assertSame(self::NAMES, Area::orderBy('name')->pluck('name')->all());
    }

    public function test_old_areas_go_but_properties_and_buyers_stay(): void
    {
        $ankawa = Area::factory()->create(['name' => 'Ankawa']);
        $kasnazan = Area::factory()->create(['name' => 'Kasnazan']);
        $renamed = Property::factory()->for($ankawa)->create();
        $moved = Property::factory()->for($kasnazan)->create();
        $buyer = BuyerRequest::factory()->create(['area_id' => $kasnazan->id]);

        $this->seed(AreaSeeder::class);

        $this->assertSame(self::NAMES, Area::orderBy('name')->pluck('name')->all());
        $this->assertSame('Turaq', $renamed->fresh()->area->name);
        $this->assertSame('32 Park', $moved->fresh()->area->name);
        $this->assertSame('32 Park', $buyer->fresh()->area->name);
    }
}
