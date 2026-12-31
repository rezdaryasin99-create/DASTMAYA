<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Feature;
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

    public function test_the_street_width_is_saved_and_shown(): void
    {
        $this->actingAs(User::factory()->agent()->create());

        $this->post('/agent/properties', $this->form(['status' => 'available', 'street_width_m' => 12]))->assertSessionHasNoErrors();
        $this->get('/properties/'.Property::sole()->id)->assertSee('Street: 12 m');

        $this->post('/agent/properties', $this->form(['street_width_m' => 0]))->assertSessionHasErrors('street_width_m');
        $this->post('/agent/properties', $this->form(['street_width_m' => '']))->assertSessionHasNoErrors();
    }

    public function test_a_saved_photo_has_no_gps_place_and_is_not_on_its_side(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->agent()->create());

        // A small photo like a phone makes: turned to the side (6), with a GPS part.
        ob_start();
        imagejpeg(imagecreatetruecolor(20, 10));
        $jpeg = ob_get_clean();
        $details = "Exif\0\0II*\0".pack('Vv', 8, 2).pack('vvVV', 0x0112, 3, 1, 6).pack('vvVV', 0x8825, 4, 1, 38)
            .pack('Vv', 0, 1).pack('vvV', 1, 2, 2)."N\0\0\0".pack('V', 0);
        $jpeg = substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($details) + 2).$details.substr($jpeg, 2);
        $this->assertSame('N', exif_read_data('data://image/jpeg;base64,'.base64_encode($jpeg))['GPSLatitudeRef']);

        $photo = UploadedFile::fake()->createWithContent('house.jpg', $jpeg);
        $this->post('/agent/properties', $this->form(['photos' => [$photo]]))->assertSessionHasNoErrors();

        $saved = Storage::disk('public')->get(Property::first()->images()->first()->path);
        $this->assertStringNotContainsString('Exif', $saved);
        $this->assertSame([10, 20], array_slice(getimagesizefromstring($saved), 0, 2));
    }

    public function test_a_broken_photo_stops_the_form(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->agent()->create());

        $photo = UploadedFile::fake()->createWithContent('house.jpg', "\xFF\xD8\xFF\xE0\x00\x10JFIF broken");
        $this->post('/agent/properties', $this->form(['photos' => [$photo]]))->assertSessionHasErrors('photos');
        $this->assertSame(0, Property::count());
    }

    public function test_the_today_page_counts_only_the_properties_of_the_agent(): void
    {
        $agent = User::factory()->agent()->create();
        Property::factory(2)->create(['agent_id' => $agent->id]);
        Property::factory()->create(['agent_id' => $agent->id, 'status' => 'sold']);
        Property::factory()->create();

        $this->actingAs($agent)->get('/dashboard')
            ->assertViewHas('numbers', ['On the website' => 2, 'Sold' => 1, 'Buyers' => 0]);

        $this->actingAs(User::factory()->admin()->create())->get('/dashboard')
            ->assertViewHas('numbers', ['On the website' => 3, 'Sold' => 1, 'Buyers' => 0]);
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

    public function test_deleting_a_shared_photo_keeps_the_file_for_the_other_property(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('sample/house-1.jpg', 'photo');
        [$first, $second] = Property::factory(2)->create();
        $firstImage = $first->images()->create(['path' => 'sample/house-1.jpg']);
        $secondImage = $second->images()->create(['path' => 'sample/house-1.jpg']);
        $this->actingAs(User::factory()->admin()->create());

        $this->delete("/agent/property-images/{$firstImage->id}");
        $this->assertModelMissing($firstImage);
        Storage::disk('public')->assertExists('sample/house-1.jpg');

        $this->delete("/agent/property-images/{$secondImage->id}");
        Storage::disk('public')->assertMissing('sample/house-1.jpg');
    }

    public function test_features_stay_unchecked_after_an_error_in_the_form(): void
    {
        $property = Property::factory()->create();
        $property->features()->attach(Feature::create(['name' => 'Garage']));
        $page = "/agent/properties/{$property->id}/edit";
        $this->actingAs($property->agent);

        $this->assertMatchesRegularExpression('/name="features\[\]"[^>]*checked/', $this->get($page)->getContent());

        $this->from($page)->put("/agent/properties/{$property->id}", $this->form(['price' => 0]))->assertRedirect($page);
        $this->assertDoesNotMatchRegularExpression('/name="features\[\]"[^>]*checked/', $this->get($page)->getContent());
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
