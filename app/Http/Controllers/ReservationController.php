<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\AvailabilityChecker;
use App\Services\CancellationService;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function search(
        Request $request,
        AvailabilityChecker $availabilityChecker
    ): View {
        if (!$request->hasAny([
            'check_in',
            'check_out',
            'guest_count',
            'has_aircon',
        ])) {
            return view('reservations.search', [
                'rooms' => collect(),
                'searched' => false,
            ]);
        }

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

        return view('reservations.search', [
            'rooms' => $rooms,
            'searched' => true,
        ]);
    }

    public function store(
        Request $request,
        ReservationService $reservationService
    ): RedirectResponse {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'has_aircon' => ['required', 'boolean'],
        ]);

        $reservation = $reservationService->createOnlineReservation(
            $request->user(),
            (int) $validated['room_id'],
            $validated['check_in'],
            $validated['check_out'],
            (int) $validated['guest_count'],
            (bool) $validated['has_aircon']
        );

        return redirect()
            ->route('reservations.confirmation', $reservation->id)
            ->with('success', 'Your reservation has been submitted successfully.');
    }

    public function confirmation(Request $request, int $id): View
    {
        $reservation = Reservation::with([
            'room.roomType',
            'guest',
        ])->findOrFail($id);

        if (
            $request->user()->role !== 'guest' ||
            (int) $reservation->guest_id !== (int) $request->user()->guestProfile?->id
        ) {
            abort(403);
        }

        return view('reservations.confirmation', [
            'reservation' => $reservation,
        ]);
    }

    public function requestCancellation(
        Request $request,
        int $id,
        CancellationService $cancellationService
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'in:My travel plans have changed.,I need to adjust my travel dates.,I selected incorrect booking details.,I have made another reservation.,I would like to make changes to my stay.,Other personal arrangements.',
            ],
        ]);

        $cancellationService->requestCancellation(
            $id,
            $request->user(),
            $validated['reason']
        );

        return redirect()
            ->route('guest.dashboard')
            ->with('success', 'Your cancellation request has been submitted for staff review.');
    }
}
