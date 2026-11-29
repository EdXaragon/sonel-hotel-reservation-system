<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomMaintenance;
use App\Models\RoomType;
use App\Models\Reservation;
use App\Models\User;
use App\Services\RoomMaintenanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RoomMaintenanceTest extends TestCase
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

    private function createReservation(Room $room): Reservation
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
            'guest_count' => 2,
            'has_aircon' => false,
            'nightly_rate' => 1000,
            'total_amount' => 2000,
            'booking_source' => 'online',
            'status' => 'confirmed',
        ]);
    }

    private function createTask(
        Room $room,
        User $staff,
        string $status = 'pending',
        string $type = 'cleaning'
    ): RoomMaintenance {
        return RoomMaintenance::create([
            'room_id' => $room->id,
            'staff_id' => $staff->id,
            'type' => $type,
            'description' => 'Test maintenance task',
            'status' => $status,
        ]);
    }

    public function test_room_with_active_reservation_cannot_receive_maintenance_task(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $this->createReservation($room);

        $service = app(RoomMaintenanceService::class);

        try {
            $service->createTask($room->id, $staff, 'cleaning');
            $this->fail('Expected validation exception was not thrown.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('room', $exception->errors());
        }

        $this->assertDatabaseCount('room_maintenance', 0);
    }

    public function test_room_cannot_receive_duplicate_active_tasks(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $this->createTask($room, $staff);

        $service = app(RoomMaintenanceService::class);

        try {
            $service->createTask($room->id, $staff, 'maintenance');
            $this->fail('Expected validation exception was not thrown.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('room', $exception->errors());
        }

        $this->assertDatabaseCount('room_maintenance', 1);
    }

    public function test_only_pending_tasks_can_be_started(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $task = $this->createTask($room, $staff, 'completed');

        $service = app(RoomMaintenanceService::class);

        $this->expectException(ValidationException::class);

        $service->startTask($task->id, $staff);
    }

    public function test_only_in_progress_tasks_can_be_completed(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $task = $this->createTask($room, $staff, 'pending');

        $service = app(RoomMaintenanceService::class);

        $this->expectException(ValidationException::class);

        $service->completeTask($task->id, $staff);
    }

    public function test_completed_task_makes_room_available_when_no_other_tasks_or_reservations_exist(): void
    {
        $staff = $this->createStaff();
        $room = $this->createRoom();

        $room->update([
            'status' => 'needs_cleaning',
        ]);

        $task = $this->createTask($room, $staff, 'in_progress');

        $service = app(RoomMaintenanceService::class);

        $service->completeTask($task->id, $staff);

        $this->assertDatabaseHas('room_maintenance', [
            'id' => $task->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => 'available',
        ]);
    }
}
