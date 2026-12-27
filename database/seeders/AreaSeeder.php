<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    /**
     * The areas where the office works: English, Kurdish, Arabic.
     */
    private const AREAS = [
        ['32 Park', '32 پارک', '32 بارك'],
        ['Turaq', 'توڕەق', 'تورق'],
        ['Baxumnara', 'باخومنارە', 'باخومنارة'],
        ['Bakhtyari', 'بەختیاری', 'بختياري'],
    ];

    /**
     * Old sample areas that get a new name. Their properties and buyers stay with them.
     */
    private const NEW_NAMES = [
        'Ankawa' => 'Turaq',
        'Gulan' => 'Baxumnara',
        'Bakhtiari' => 'Bakhtyari',
    ];

    /**
     * It is safe to run this again. It never deletes a property or a buyer.
     */
    public function run(): void
    {
        // All the steps work, or nothing changes.
        DB::transaction(function () {
            foreach (self::NEW_NAMES as $old => $new) {
                if (Area::where('name', $new)->doesntExist()) {
                    Area::where('name', $old)->update(['name' => $new]);
                }
            }

            foreach (self::AREAS as [$name, $kurdish, $arabic]) {
                Area::updateOrCreate(['name' => $name], ['name_ku' => $kurdish, 'name_ar' => $arabic]);
            }

            // Everything in another area moves to 32 Park. Then that area is empty and can go.
            $office = Area::firstWhere('name', '32 Park');

            foreach (Area::whereNotIn('name', array_column(self::AREAS, 0))->get() as $area) {
                $area->properties()->update(['area_id' => $office->id]);
                $area->buyerRequests()->update(['area_id' => $office->id]);
                $area->delete();
            }
        });
    }
}
