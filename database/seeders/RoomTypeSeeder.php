<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void   
    {
        $roomTypes = [
            [
                'name' => 'Standard',
                'description' => 'Comfortable standard accommodation.',
            ],
            [
                'name' => 'Deluxe',
                'description' => 'Spacious deluxe accommodation.',
            ],
            [
                'name' => 'Family',
                'description' => 'Accommodation suitable for families.',
            ],
        ];

        foreach ($roomTypes as $roomType) {
            RoomType::updateOrCreate(
                ['name' => $roomType['name']],
                ['description' => $roomType['description']]
            );
        }
    }
}
