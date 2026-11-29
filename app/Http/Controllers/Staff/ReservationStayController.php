<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ReservationStayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ReservationStayController extends Controller
{
    public function checkIn(
        int $id,
        ReservationStayService $service
    ): RedirectResponse {
        $service->checkIn($id, Auth::user());

        return back()->with('success', 'Guest checked in successfully. Room is now occupied.');
    }

    public function checkOut(
        int $id,
        ReservationStayService $service
    ): RedirectResponse {
        $service->checkOut($id, Auth::user());

        return back()->with('success', 'Guest checked out successfully. Room needs cleaning.');
    }
}
