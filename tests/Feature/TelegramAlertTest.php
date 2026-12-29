<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\BuyerRequest;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramAlertTest extends TestCase
{
    use RefreshDatabase;

    /** No test sends a real message: Http::fake answers in place of Telegram. */
    private function fakeTelegram(array $result = [], bool $ok = true): void
    {
        Http::preventStrayRequests();
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => $ok, 'result' => $result])]);
    }

    public function test_the_buyer_gets_one_message_and_never_a_second(): void
    {
        $this->fakeTelegram();
        [$property, $buyer] = $this->propertyAndBuyer();

        foreach (['available', 'offered', 'available'] as $status) {
            $this->patch("/agent/properties/{$property->id}/status", ['status' => $status]);
        }

        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['chat_id'] === 12345);
        $this->assertNotNull($buyer->properties()->first()->pivot->notified_at);
    }

    public function test_the_message_is_in_the_language_of_the_buyer(): void
    {
        $this->fakeTelegram();
        [$property, $buyer] = $this->propertyAndBuyer();
        $buyer->language = 'ckb';
        $buyer->save();

        $this->patch("/agent/properties/{$property->id}/status", ['status' => 'available']);

        Http::assertSent(fn ($request) => str_contains($request['text'], 'سڵاو'));
        $this->assertTrue(app()->isLocale('en'));
    }

    public function test_the_office_chooses_the_language_of_the_buyer(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => Role::Agent]));
        $buyer = ['name' => 'Sample Buyer', 'phone' => '0000 000 0000', 'type' => 'land'];

        $this->get('/agent/buyer-requests/create')->assertSee('name="language"', false);
        $this->post('/agent/buyer-requests', [...$buyer, 'language' => 'ar']);
        $this->assertSame('ar', BuyerRequest::sole()->language);

        $this->post('/agent/buyer-requests', [...$buyer, 'language' => 'xx'])->assertSessionHasErrors('language');
        $this->assertSame(1, BuyerRequest::count());
    }

    public function test_if_telegram_fails_the_property_is_saved_and_the_buyer_is_not_told(): void
    {
        $this->fakeTelegram(ok: false);
        [$property, $buyer] = $this->propertyAndBuyer();

        $this->patch("/agent/properties/{$property->id}/status", ['status' => 'available']);

        $this->assertSame('available', $property->fresh()->status);
        $this->assertNull($buyer->properties()->first()->pivot->notified_at);
    }

    public function test_a_cancelled_buyer_gets_no_message(): void
    {
        $this->fakeTelegram();
        [$property, $buyer] = $this->propertyAndBuyer();
        $buyer->status = 'cancelled';
        $buyer->save();

        $this->patch("/agent/properties/{$property->id}/status", ['status' => 'available']);

        Http::assertNothingSent();
    }

    public function test_pressing_start_connects_the_buyer(): void
    {
        $buyer = BuyerRequest::factory()->create();
        $this->fakeTelegram([[
            'update_id' => 1,
            'message' => ['chat' => ['id' => 777, 'type' => 'private'], 'text' => "/start {$buyer->telegram_token}"],
        ]]);

        $this->artisan('telegram:listen --once')->assertSuccessful();

        $this->assertSame(777, $buyer->fresh()->telegram_chat_id);
    }

    private function propertyAndBuyer(): array
    {
        $property = Property::factory()->create(['status' => 'offered']);
        $buyer = BuyerRequest::factory()->create([
            'type' => $property->type, 'area_id' => $property->area_id, 'min_size_m2' => null,
        ]);
        $buyer->telegram_chat_id = 12345;
        $buyer->save();
        $this->actingAs($property->agent);

        return [$property, $buyer];
    }
}
