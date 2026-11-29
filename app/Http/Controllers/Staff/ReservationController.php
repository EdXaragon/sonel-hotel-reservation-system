<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationCancellation;
use App\Services\CancellationService;
use App\Services\ReservationReviewService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = [
            'pending',
            'approved',
            'confirmed',
            'checked_in',
            'checked_out',
            'cancellation_requested',
            'cancelled',
            'rejected',
        ];

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:' . implode(',', $statuses)],
        ]);

        $reservations = Reservation::query()
            ->with([
                'guest',
                'room.roomType',
                'billing',
            ])
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('booking_reference', 'like', "%{$search}%")
                        ->orWhereHas('guest', function ($guestQuery) use ($search) {
                            $guestQuery
                                ->where('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('room', function ($roomQuery) use ($search) {
                            $roomQuery->where(
                                'room_number',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $cancellationRequests = ReservationCancellation::query()
            ->with([
                'reservation.guest',
                'reservation.room.roomType',
                'requestedBy',
            ])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('staff.reservations.index', compact(
            'reservations',
            'cancellationRequests'
        ));
    }

    public function approve(
        int $id,
        ReservationReviewService $service
    ): RedirectResponse {
        $service->approve($id, auth()->user());

        return back()->with(
            'success',
            'Reservation approved successfully. Billing record created.'
        );
    }

    public function reject(
        Request $request,
        int $id,
        ReservationReviewService $service
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $service->reject(
            $id,
            auth()->user(),
            $validated['reason']
        );

        return back()->with(
            'success',
            'Reservation rejected successfully.'
        );
    }

    public function reviewCancellation(
        Request $request,
        int $id,
        CancellationService $service
    ): RedirectResponse {
        $approvedRemarks = [
            'Your cancellation request has been reviewed successfully.',
            'Thank you for informing us in advance.',
            'Your reservation cancellation has been processed.',
            'Please contact us if you need further assistance.',
        ];

        $rejectedRemarks = [
            'Your reservation remains active. We look forward to serving you.',
            'Thank you for your understanding.',
            'Please contact us if you need further assistance.',
        ];

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $allowedRemarks = $validated['decision'] === 'approve'
            ? $approvedRemarks
            : $rejectedRemarks;

        if (
            !empty($validated['review_notes']) &&
            !in_array($validated['review_notes'], $allowedRemarks, true)
        ) {
            return back()
                ->withErrors([
                    'review_notes' => 'Please select a valid remark for this decision.',
                ])
                ->withInput();
        }

        $service->reviewCancellation(
            $id,
            auth()->user(),
            $validated['decision'] === 'approve',
            $validated['review_notes'] ?? null
        );

        return back()->with(
            'success',
            $validated['decision'] === 'approve'
                ? 'Cancellation approved. Reservation cancelled.'
                : 'Cancellation rejected. Reservation status restored.'
        );
    }
}
