<?php

namespace Tests\Feature;

use App\Models\BuyerRequest;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_visitor_saves_a_request_and_sees_what_fits(): void
    {
        Property::factory()->create(['type' => 'land', 'price' => 45000]);

        $this->post('/tell-us', ['name' => 'Test Buyer', 'phone' => '0000 000 0000', 'type' => 'land'])
            ->assertRedirect('/tell-us/saved');

        $this->get('/tell-us/saved')
            ->assertSee('$45,000')
            ->assertSee(BuyerRequest::first()->telegram_token);
    }

    public function test_another_visitor_cannot_open_the_saved_page(): void
    {
        BuyerRequest::factory()->create();

        $this->get('/tell-us/saved')->assertRedirect('/tell-us');
    }

    public function test_an_empty_form_shows_errors(): void
    {
        $this->post('/tell-us', [])->assertSessionHasErrors(['name', 'phone', 'type']);
    }
}
