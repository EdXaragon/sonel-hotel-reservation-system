<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationCancellation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\CancellationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CancellationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'guest'): User
    {
        return User::factory()->create([
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createReservation(
        User $guestUser,
        string $status = 'confirmed'
    ): Reservation {
        $roomType = RoomType::create([
            'name' => 'Standard',
            'description' => 'Standard room',
        ]);

        $room = Room::create([
            'room_number' => '101',
            'room_type_id' => $roomType->id,
            'capacity' => 2,
            'description' => 'Test room',
            'status' => 'available',
        ]);

        $guest = Guest::create([
            'user_id' => $guestUser->id,
            'full_name' => 'Test Guest',
            'email' => $guestUser->email,
            'contact_number' => '09123456789',
        ]);

        return Reservation::create([
            'booking_reference' => 'SONEL-TEST-001',
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'created_by' => $guestUser->id,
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

    public function test_guest_can_request_cancellation_of_own_reservation(): void
    {
        $guest = $this->createUser();
        $reservation = $this->createReservation($guest);

        $cancellation = app(CancellationService::class)
            ->requestCancellation(
                $reservation->id,
                $guest,
                'Change of travel plans.'
            );

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'cancellation_requested',
        ]);

        $this->assertDatabaseHas('reservation_cancellations', [
            'id' => $cancellation->id,
            'reservation_id' => $reservation->id,
            'requested_by' => $guest->id,
            'status' => 'pending',
            'previous_status' => 'confirmed',
        ]);
    }

    public function test_guest_cannot_request_cancellation_of_another_guests_reservation(): void
    {
        $owner = $this->createUser();
        $anotherGuest = $this->createUser();

        $reservation = $this->createReservation($owner);

        $this->expectException(ValidationException::class);

        app(CancellationService::class)
            ->requestCancellation(
                $reservation->id,
                $anotherGuest,
                'Trying to cancel another reservation.'
            );
    }

    public function test_staff_can_approve_cancellation_request(): void
    {
        $guest = $this->createUser();
        $staff = $this->createUser('staff');

        $reservation = $this->createReservation($guest);

        $service = app(CancellationService::class);

        $cancellation = $service->requestCancellation(
            $reservation->id,
            $guest,
            'Unable to travel.'
        );

        $service->reviewCancellation(
            $cancellation->id,
            $staff,
            true,
            'Cancellation approved.'
        );

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('reservation_cancellations', [
            'id' => $cancellation->id,
            'status' => 'approved',
            'reviewed_by' => $staff->id,
        ]);
    }

    public function test_rejected_cancellation_restores_previous_reservation_status(): void
    {
        $guest = $this->createUser();
        $staff = $this->createUser('staff');

        $reservation = $this->createReservation($guest);

        $service = app(CancellationService::class);

        $cancellation = $service->requestCancellation(
            $reservation->id,
            $guest,
            'Change of plans.'
        );

        $service->reviewCancellation(
            $cancellation->id,
            $staff,
            false,
            'Cancellation request rejected.'
        );

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
        ]);

        $this->assertDatabaseHas('reservation_cancellations', [
            'id' => $cancellation->id,
            'status' => 'rejected',
            'reviewed_by' => $staff->id,
        ]);
    }

    public function test_guest_cannot_submit_duplicate_pending_cancellation_requests(): void
    {
        $guest = $this->createUser();
        $reservation = $this->createReservation($guest);

        $service = app(CancellationService::class);

        $service->requestCancellation(
            $reservation->id,
            $guest,
            'First request.'
        );

        $this->expectException(ValidationException::class);

        $service->requestCancellation(
            $reservation->id,
            $guest,
            'Second request.'
        );
    }

    public function test_guest_can_submit_new_request_after_previous_request_was_rejected(): void
    {
        $guest = $this->createUser();
        $staff = $this->createUser('staff');

        $reservation = $this->createReservation($guest);

        $service = app(CancellationService::class);

        $firstRequest = $service->requestCancellation(
            $reservation->id,
            $guest,
            'First cancellation request.'
        );

        $service->reviewCancellation(
            $firstRequest->id,
            $staff,
            false,
            'Reservation remains active.'
        );

        $secondRequest = $service->requestCancellation(
            $reservation->id,
            $guest,
            'Second cancellation request.'
        );

        $this->assertNotEquals(
            $firstRequest->id,
            $secondRequest->id
        );

        $this->assertDatabaseHas('reservation_cancellations', [
            'id' => $firstRequest->id,
            'status' => 'rejected',
        ]);

        $this->assertDatabaseHas('reservation_cancellations', [
            'id' => $secondRequest->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'cancellation_requested',
        ]);
    }
}