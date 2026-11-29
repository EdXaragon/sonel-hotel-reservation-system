<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\AvailabilityChecker;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalkInReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService
    ) {}

    public function create(): View
    {
        return view('staff.reservations.walk-in-create');
    }

    public function availableRooms(
        Request $request,
        AvailabilityChecker $availabilityChecker
    ): JsonResponse {
        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'has_aircon' => ['required', 'boolean'],
        ]);

        $rooms = $availabilityChecker->availableRooms(
            $validated['check_in'],
            $validated['check_out'],
            (int) $validated['guest_count'],
            (bool) $validated['has_aircon']
        );

        return response()->json([
            'rooms' => $rooms->map(function ($room) {
                $price = $room->roomType?->prices?->first();

                return [
                    'id' => $room->id,
                    'room_number' => $room->room_number,
                    'room_type' => $room->roomType?->name ?? 'Room',
                    'capacity' => $room->capacity,
                    'room_status' => $room->status,
                    'conflicts' => (int) $room->has_conflicting_reservation,
                    'nightly_rate' => $price?->nightly_rate,
                ];
            })->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'has_aircon' => ['required', 'boolean'],
        ]);

        $reservation = $this->reservationService->createWalkInReservation(
            $request->user(),
            [
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'address' => $validated['address'] ?? null,
            ],
            (int) $validated['room_id'],
            $validated['check_in'],
            $validated['check_out'],
            (int) $validated['guest_count'],
            (bool) $validated['has_aircon']
        );

        return redirect()
            ->route('staff.reservations.index')
            ->with(
                'success',
                'Walk-in reservation created successfully. Booking Reference: '
                    . $reservation->booking_reference
            );
    }
}
