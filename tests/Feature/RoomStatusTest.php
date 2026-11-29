<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomMaintenance;
use App\Models\RoomType;
use App\Models\User;
use App\Services\RoomManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RoomStatusTest extends TestCase
{
    use RefreshDatabase;

    private function createStaff(): User
    {
        return User::factory()->create([
            'role' => 'staff',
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

    private function createReservation(
        Room $room,
        string $status = 'confirmed'
    ): Reservation {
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
            'guest_count' => 2,
            'has_aircon' => false,
            'nightly_rate' => 1000,
            'total_amount' => 2000,
            'booking_source' => 'online',
            'status' => $status,
        ]);
    }

    public function test_room_cannot_be_marked_occupied_without_check_in(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $staff, 'occupied');
    }

    public function test_room_cannot_be_marked_available_with_active_reservation(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $this->createReservation($room);

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $staff, 'available');
    }

    public function test_room_cannot_be_manually_marked_needs_cleaning(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $staff, 'needs_cleaning');
    }

    public function test_room_cannot_be_manually_marked_under_maintenance(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $staff, 'under_maintenance');
    }

    public function test_guest_cannot_manage_room_status(): void
    {
        $guest = User::factory()->create([
            'role' => 'guest',
            'is_active' => true,
        ]);

        $room = $this->createRoom();

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $guest, 'occupied');
    }

    public function test_room_cannot_be_available_while_maintenance_task_is_active(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        RoomMaintenance::create([
            'room_id' => $room->id,
            'staff_id' => $staff->id,
            'type' => 'cleaning',
            'description' => 'Cleaning task',
            'status' => 'in_progress',
        ]);

        $service = app(RoomManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateRoomStatus($room->id, $staff, 'available');
    }
}
