<?php

namespace Database\Seeders;

use App\Models\RoomPrice;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomPriceSeeder extends Seeder
{
    public function run(): void
    {
        $prices = [
            ['type' => 'Standard', 'aircon' => false, 'rate' => 1000],
            ['type' => 'Standard', 'aircon' => true, 'rate' => 1300],

            ['type' => 'Deluxe', 'aircon' => false, 'rate' => 1500],
            ['type' => 'Deluxe', 'aircon' => true, 'rate' => 1800],

            ['type' => 'Family', 'aircon' => false, 'rate' => 2200],
            ['type' => 'Family', 'aircon' => true, 'rate' => 2600],
        ];

        foreach ($prices as $priceData) {
            $roomType = RoomType::where('name', $priceData['type'])
                ->firstOrFail();

            RoomPrice::updateOrCreate(
                [
                    'room_type_id' => $roomType->id,
                    'has_aircon' => $priceData['aircon'],
                ],
                [
                    'nightly_rate' => $priceData['rate'],
                ]
            );
        }
    }
}
