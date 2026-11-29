<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    /**
     * Display all reservations for admin monitoring.
     */
    public function index(Request $request): View
    {
        $query = Reservation::with([
            'guest',
            'room.roomType',
            'createdBy',
            'billing',
        ])->latest();

        // Search by booking reference or guest name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhereHas('guest', function ($guestQuery) use ($search) {
                        $guestQuery->where('full_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by reservation status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by booking source
        if ($request->filled('source')) {
            $query->where('booking_source', $request->source);
        }

        $reservations = $query->paginate(15)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Display reservation details for admin monitoring.
     */
    public function show(int $id): View
    {
        $reservation = Reservation::with([
            'guest',
            'room.roomType',
            'createdBy',
            'billing',
            'cancellations',
        ])->findOrFail($id);

        return view('admin.reservations.show', compact('reservation'));
    }
}
