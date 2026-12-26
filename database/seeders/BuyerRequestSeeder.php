<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\BuyerRequest;
use App\Services\BuyerMatcher;
use Illuminate\Database\Seeder;

class BuyerRequestSeeder extends Seeder
{
    public function run(): void
    {
        $areas = Area::all();

        BuyerRequest::factory(8)
            ->state(fn () => ['area_id' => $areas->random()->id])
            ->create()
            ->each(function ($buyerRequest) {
                app(BuyerMatcher::class)->matchRequest($buyerRequest);

                // Most buyers already know. The first two still wait for a call.
                if ($buyerRequest->id > 2) {
                    $buyerRequest->properties()->newPivotQuery()->update(['notified_at' => now()]);
                }
            });
    }
}
