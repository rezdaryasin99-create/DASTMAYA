<?php

namespace Tests\Feature;

use App\Models\BuyerRequest;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerMatchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_buyer_matches_when_the_property_goes_on_the_website(): void
    {
        $property = Property::factory()->create(['status' => 'offered', 'type' => 'land', 'size_m2' => 250]);
        $buyer = $this->buyer(['type' => 'land', 'area_id' => $property->area_id, 'min_size_m2' => 200]);

        $this->actingAs($property->agent);
        $this->assertCount(0, $buyer->properties()->get());

        $this->patch("/agent/properties/{$property->id}/status", ['status' => 'available']);
        $this->assertCount(1, $buyer->properties()->get());
    }

    public function test_these_buyers_do_not_match(): void
    {
        $property = Property::factory()->create(['status' => 'offered', 'type' => 'land', 'size_m2' => 250, 'price' => 60000]);
        $wanted = ['type' => 'land', 'area_id' => $property->area_id, 'min_size_m2' => 200];

        $this->buyer(['type' => 'house'] + $wanted);
        $this->buyer(['min_size_m2' => 251] + $wanted);
        $this->buyer(['max_price' => 59999] + $wanted);
        $this->buyer(['area_id' => Property::factory()->create()->area_id] + $wanted);

        $this->actingAs($property->agent)
            ->patch("/agent/properties/{$property->id}/status", ['status' => 'available']);

        $this->assertCount(0, $property->buyerRequests()->get());
    }

    public function test_a_buyer_without_an_area_matches_every_area(): void
    {
        $property = Property::factory()->create(['type' => 'house', 'size_m2' => 300]);

        $this->actingAs($property->agent)->post('/agent/buyer-requests', [
            'name' => 'Test Buyer', 'phone' => '0000 000 0000', 'type' => 'house',
        ])->assertSessionHasNoErrors();

        $this->assertCount(1, BuyerRequest::first()->properties);
    }

    public function test_after_a_call_the_buyer_is_marked_as_told(): void
    {
        $property = Property::factory()->create();
        $buyer = $this->buyer(['type' => $property->type]);
        $buyer->properties()->attach($property);

        $this->actingAs($property->agent)->patch("/agent/buyer-requests/{$buyer->id}/told/{$property->id}");

        $this->assertNotNull($buyer->properties()->first()->pivot->notified_at);
    }

    public function test_only_the_office_sees_buyers(): void
    {
        $this->get('/agent/buyer-requests')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/agent/buyer-requests')->assertForbidden();
    }

    private function buyer(array $wish): BuyerRequest
    {
        return BuyerRequest::factory()->create(['area_id' => null, 'min_size_m2' => null, ...$wish]);
    }
}
