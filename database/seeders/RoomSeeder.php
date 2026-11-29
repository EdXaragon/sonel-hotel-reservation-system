<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['room_number' => '101', 'type' => 'Standard', 'capacity' => 2],
            ['room_number' => '102', 'type' => 'Standard', 'capacity' => 2],
            ['room_number' => '103', 'type' => 'Standard', 'capacity' => 2],
            ['room_number' => '201', 'type' => 'Deluxe', 'capacity' => 3],
            ['room_number' => '202', 'type' => 'Deluxe', 'capacity' => 3],
            ['room_number' => '301', 'type' => 'Family', 'capacity' => 5],
            ['room_number' => '302', 'type' => 'Family', 'capacity' => 5],
        ];

        foreach ($rooms as $roomData) {
            $roomType = RoomType::where('name', $roomData['type'])->firstOrFail();

            Room::updateOrCreate(
                ['room_number' => $roomData['room_number']],
                [
                    'room_type_id' => $roomType->id,
                    'capacity' => $roomData['capacity'],
                    'description' => $roomData['type'] . ' Room',
                    'status' => 'available',
                ]
            );
        }
    }
}
