<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalReservations = Reservation::count();

        $pendingReservations = Reservation::where('status', 'pending')
            ->count();

        $checkedInReservations = Reservation::where('status', 'checked_in')
            ->count();

        $checkedOutReservations = Reservation::where('status', 'checked_out')
            ->count();

        $roomsNeedingCleaning = Room::where('status', 'needs_cleaning')
            ->count();

        return view('staff.dashboard', compact(
            'totalReservations',
            'pendingReservations',
            'checkedInReservations',
            'checkedOutReservations',
            'roomsNeedingCleaning'
        ));
    }
}
