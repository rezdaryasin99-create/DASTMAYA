<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Owner;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfficeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_only_the_office_opens_the_office_pages(): void
    {
        foreach (['/agent/properties', '/agent/owners'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }

        $this->actingAs(User::factory()->create())->get('/agent/properties')->assertForbidden();
        $this->actingAs(User::factory()->agent()->create())->get('/agent/properties')->assertOk();
    }

    public function test_an_agent_saves_a_property_that_belongs_to_them(): void
    {
        $agent = User::factory()->agent()->create();

        $this->actingAs($agent)
            ->post('/agent/properties', $this->form(['agent_id' => 999]))
            ->assertRedirect('/agent/properties');

        $this->assertSame($agent->id, Property::first()->agent_id);
    }

    public function test_land_with_bedrooms_is_refused(): void
    {
        $this->actingAs(User::factory()->agent()->create())
            ->post('/agent/properties', $this->form(['bedrooms' => 3]))
            ->assertSessionHasErrors('bedrooms');
    }

    public function test_an_agent_cannot_change_the_property_of_another_agent(): void
    {
        $property = Property::factory()->create();
        $other = User::factory()->agent()->create();

        $this->actingAs($other)->get("/agent/properties/{$property->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/agent/properties/{$property->id}", $this->form())->assertForbidden();
        $this->actingAs($other)->patch("/agent/properties/{$property->id}/status", ['status' => 'sold'])->assertForbidden();
        $this->actingAs($other)->delete("/agent/properties/{$property->id}")->assertForbidden();

        $this->assertSame('available', $property->fresh()->status);
    }

    public function test_an_admin_can_change_every_property(): void
    {
        $property = Property::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->patch("/agent/properties/{$property->id}/status", ['status' => 'sold']);

        $this->assertSame('sold', $property->fresh()->status);
    }

    public function test_an_area_that_is_used_cannot_be_deleted(): void
    {
        $area = Property::factory()->create()->area;

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/admin/areas/{$area->id}")
            ->assertSessionHasErrors('area');

        $this->assertModelExists($area);
    }

    public function test_a_photo_is_saved_and_deleted(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->agent()->create());

        $photo = UploadedFile::fake()->createWithContent('house.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
        $this->post('/agent/properties', $this->form(['photos' => [$photo]]))->assertSessionHasNoErrors();

        $image = Property::first()->images()->first();
        Storage::disk('public')->assertExists($image->path);

        $this->delete("/agent/property-images/{$image->id}");
        Storage::disk('public')->assertMissing($image->path);
    }

    public function test_the_today_page_shows_old_offers_until_the_owner_answers(): void
    {
        $property = Property::factory()->create();
        $property->checked_at = now()->subDays(31);
        $property->save();

        $this->actingAs($property->agent);
        $this->get('/dashboard')->assertSee($property->owner->phone);
        $this->patch("/agent/properties/{$property->id}/check");
        $this->get('/dashboard')->assertDontSee($property->owner->phone);
    }

    private function form(array $changes = []): array
    {
        return [
            'type' => 'land',
            'status' => 'offered',
            'area_id' => Area::factory()->create()->id,
            'owner_id' => Owner::factory()->create()->id,
            'address' => 'Test Street 1',
            'size_m2' => 200,
            'price' => 50000,
            'description' => 'Test land.',
            ...$changes,
        ];
    }
}
