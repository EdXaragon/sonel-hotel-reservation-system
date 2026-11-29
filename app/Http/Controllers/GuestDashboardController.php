<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $guest = $request->user()->guestProfile;

        $reservations = $guest
            ? $guest->reservations()
                ->with([
                    'room.roomType',
                    'billing.payments',
                    'cancellations',
                ])
                ->latest()
                ->paginate(10)
            : collect();

        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->take(20)
            ->get();

        return view('guest.dashboard', [
            'reservations' => $reservations,
            'notifications' => $notifications,
        ]);
    }
}
