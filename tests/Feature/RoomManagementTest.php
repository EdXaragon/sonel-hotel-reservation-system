<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function createRoom(): Room
    {
        $type = RoomType::create([
            'name' => 'Standard',
            'description' => 'Standard room',
        ]);

        return Room::create([
            'room_number' => '101',
            'room_type_id' => $type->id,
            'capacity' => 2,
            'description' => 'Test room',
            'status' => 'available',
        ]);
    }

    private function createReservation(Room $room, int $guestCount = 2): Reservation
    {
        $guest = Guest::create([
            'full_name' => 'Test Guest',
            'email' => 'guest@example.com',
            'contact_number' => '09123456789',
        ]);

        return Reservation::create([
            'booking_reference' => 'SONEL-TEST-001',
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => '2026-12-01',
            'check_out' => '2026-12-03',
            'guest_count' => $guestCount,
            'has_aircon' => false,
            'nightly_rate' => 1000,
            'total_amount' => 2000,
            'booking_source' => 'online',
            'status' => 'confirmed',
        ]);
    }

    public function test_room_number_cannot_be_changed_with_reservation_history(): void
    {
        $this->actingAs($this->createAdmin());

        $room = $this->createRoom();
        $this->createReservation($room);

        $response = $this->put(route('admin.rooms.update', $room->id), [
            'room_number' => '102',
            'room_type_id' => $room->room_type_id,
            'capacity' => 2,
            'description' => 'Updated room',
        ]);

        $response->assertSessionHasErrors('room_number');

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'room_number' => '101',
        ]);
    }

    public function test_room_type_cannot_be_changed_with_reservation_history(): void
    {
        $this->actingAs($this->createAdmin());

        $room = $this->createRoom();
        $this->createReservation($room);

        $newType = RoomType::create([
            'name' => 'Deluxe',
            'description' => 'Deluxe room',
        ]);

        $response = $this->put(route('admin.rooms.update', $room->id), [
            'room_number' => '101',
            'room_type_id' => $newType->id,
            'capacity' => 2,
            'description' => 'Updated room',
        ]);

        $response->assertSessionHasErrors('room_type_id');

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'room_type_id' => $room->room_type_id,
        ]);
    }

    public function test_capacity_cannot_be_lower_than_active_reservation_guest_count(): void
    {
        $this->actingAs($this->createAdmin());

        $room = $this->createRoom();
        $this->createReservation($room, 2);

        $response = $this->put(route('admin.rooms.update', $room->id), [
            'room_number' => '101',
            'room_type_id' => $room->room_type_id,
            'capacity' => 1,
            'description' => 'Updated room',
        ]);

        $response->assertSessionHasErrors('capacity');

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'capacity' => 2,
        ]);
    }

    public function test_valid_room_details_can_be_updated(): void
    {
        $this->actingAs($this->createAdmin());

        $room = $this->createRoom();

        $response = $this->put(route('admin.rooms.update', $room->id), [
            'room_number' => '101',
            'room_type_id' => $room->room_type_id,
            'capacity' => 4,
            'description' => 'Updated room description',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'capacity' => 4,
            'description' => 'Updated room description',
        ]);
    }
}
