<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\ReservationStayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ReservationStayTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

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

    public function test_confirmed_reservation_can_be_checked_in(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();
        $reservation = $this->createReservation($room);

        app(ReservationStayService::class)
            ->checkIn($reservation->id, $staff);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'checked_in',
        ]);

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => 'occupied',
        ]);
    }

    public function test_unconfirmed_reservation_cannot_be_checked_in(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();
        $reservation = $this->createReservation($room, 'approved');

        $this->expectException(ValidationException::class);

        app(ReservationStayService::class)
            ->checkIn($reservation->id, $staff);
    }

    public function test_checked_in_reservation_can_be_checked_out(): void
    {
        Carbon::setTestNow('2026-12-03 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();

        $room->update([
            'status' => 'occupied',
        ]);

        $reservation = $this->createReservation($room, 'checked_in');

        app(ReservationStayService::class)
            ->checkOut($reservation->id, $staff);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'checked_out',
        ]);

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => 'needs_cleaning',
        ]);
    }

    public function test_confirmed_reservation_can_be_checked_out_after_scheduled_stay(): void
    {
        Carbon::setTestNow('2026-12-03 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();
        $reservation = $this->createReservation($room, 'confirmed');

        app(ReservationStayService::class)
            ->checkOut($reservation->id, $staff);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'checked_out',
        ]);

        // A missed check-in must not change the room status.
        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => 'available',
        ]);
    }

    public function test_confirmed_reservation_cannot_be_checked_out_before_checkout_date(): void
    {
        Carbon::setTestNow('2026-12-02 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();
        $reservation = $this->createReservation($room, 'confirmed');

        $this->expectException(ValidationException::class);

        app(ReservationStayService::class)
            ->checkOut($reservation->id, $staff);
    }

    public function test_other_reservation_status_cannot_be_checked_out(): void
    {
        Carbon::setTestNow('2026-12-03 10:00:00');

        $staff = $this->createStaff();
        $room = $this->createRoom();
        $reservation = $this->createReservation($room, 'approved');

        $this->expectException(ValidationException::class);

        app(ReservationStayService::class)
            ->checkOut($reservation->id, $staff);
    }

    public function test_guest_cannot_process_check_in(): void
    {
        Carbon::setTestNow('2026-12-01 10:00:00');

        $guest = User::factory()->create([
            'role' => 'guest',
            'is_active' => true,
        ]);

        $room = $this->createRoom();
        $reservation = $this->createReservation($room);

        $this->expectException(ValidationException::class);

        app(ReservationStayService::class)
            ->checkIn($reservation->id, $guest);
    }
}
