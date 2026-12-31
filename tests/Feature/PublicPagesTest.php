<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_visitor_sees_available_properties_without_an_account(): void
    {
        $property = Property::factory()->create(['price' => 77000]);

        $this->get('/')->assertOk()->assertSee('$77,000');
        $this->get('/properties')->assertOk()->assertSee('$77,000');
        $this->get("/properties/{$property->id}")->assertOk();
    }

    public function test_a_visitor_cannot_see_an_offered_property(): void
    {
        $property = Property::factory()->create(['price' => 77000, 'status' => 'offered']);

        $this->get('/properties')->assertDontSee('$77,000');
        $this->get("/properties/{$property->id}")->assertNotFound();
    }

    public function test_a_property_page_shows_others_in_the_same_area(): void
    {
        $property = Property::factory()->create();
        Property::factory()->create(['area_id' => $property->area_id, 'price' => 71000]);
        Property::factory()->create(['area_id' => $property->area_id, 'price' => 72000, 'status' => 'sold']);
        Property::factory()->create(['price' => 73000]);

        $this->get("/properties/{$property->id}")
            ->assertSee('$71,000')
            ->assertDontSee('$72,000')
            ->assertDontSee('$73,000');
    }

    public function test_the_owner_and_the_address_stay_private(): void
    {
        $property = Property::factory()->create(['address' => 'Secret Street 5']);

        $this->get("/properties/{$property->id}")
            ->assertDontSee($property->owner->phone)
            ->assertDontSee($property->owner->name)
            ->assertDontSee('Secret Street 5');
    }

    public function test_search_uses_the_type_and_the_price(): void
    {
        Property::factory()->create(['type' => 'land', 'price' => 50000]);
        Property::factory()->create(['type' => 'land', 'price' => 90000]);
        Property::factory()->create(['type' => 'house', 'price' => 40000]);

        $this->get('/properties?type=land&max_price=60000')
            ->assertSee('$50,000')
            ->assertDontSee('$90,000')
            ->assertDontSee('$40,000');
    }

    public function test_a_wrong_search_shows_an_error(): void
    {
        $this->get('/properties?max_price=abc')->assertSessionHasErrors('max_price');
    }

    public function test_a_search_with_a_list_in_the_address_does_not_break_the_page(): void
    {
        foreach (['type', 'area_id', 'min_size_m2', 'max_price'] as $filter) {
            $this->followingRedirects()->get("/properties?{$filter}[]=x")->assertOk();
        }
    }

    public function test_the_language_changes_and_kurdish_reads_from_right_to_left(): void
    {
        $this->from('/properties')->get('/language/ckb')->assertRedirect('/properties');
        $this->get('/properties')->assertSee('dir="rtl"', false)->assertSee('زەوی و خانوو بۆ فرۆشتن');

        $this->get('/language/ar');
        $this->get('/properties')->assertSee('أراضي وبيوت للبيع');

        $this->get('/language/xx')->assertNotFound();
    }

    public function test_a_property_without_a_photo_says_so(): void
    {
        $property = Property::factory()->create();

        $this->get("/properties/{$property->id}")->assertSee('No photo yet');
    }

    public function test_the_photographers_are_named(): void
    {
        $this->get('/photo-credits')->assertOk()->assertSee(config('photos')[0]['author']);
    }

    public function test_a_new_visitor_sees_kurdish_first(): void
    {
        config(['dastmaya.first_language' => 'ckb']);

        $this->get('/')->assertSee('lang="ckb"', false)->assertSee('دەتەوێت چی بکڕیت؟')->assertSee('32 پارک، هەولێر');
    }

    public function test_the_menu_opens_every_page(): void
    {
        foreach (['/', '/properties', '/about', '/contact'] as $page) {
            $this->get($page)
                ->assertOk()
                ->assertSeeInOrder(['Home', 'Properties', 'About us', 'Contact us'])
                ->assertSee('aria-current="page"', false);
        }
    }

    public function test_the_about_page_shows_the_areas_from_the_database(): void
    {
        Area::factory()->create(['name' => 'Sample Area']);

        $this->get('/about')->assertOk()->assertSee('Our promise')->assertSee('Sample Area');
    }

    public function test_the_contact_page_shows_the_office_details_from_the_settings(): void
    {
        config(['dastmaya.contact_name' => 'Sample Name', 'dastmaya.phone' => '0000 000 0000']);

        $this->get('/contact')->assertSee('Sample Name')->assertSee('0000 000 0000')->assertSee('Opposite Italian Village 1')->assertSee(config('dastmaya.map_url'));
    }

    public function test_every_text_is_in_all_languages(): void
    {
        $kurdish = json_decode(file_get_contents(lang_path('ckb.json')), true);
        $arabic = json_decode(file_get_contents(lang_path('ar.json')), true);

        $this->assertSame(array_keys($kurdish), array_keys($arabic));
    }
}
