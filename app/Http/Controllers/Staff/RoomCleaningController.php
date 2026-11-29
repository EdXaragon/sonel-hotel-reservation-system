<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomCleaningController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with('roomType')
            ->where('status', 'needs_cleaning')
            ->orderBy('room_number')
            ->paginate(10);

        return view('staff.rooms.cleaning', compact('rooms'));
    }

    public function markAvailable(
        int $id,
        AuditLogService $auditLogService
    ): RedirectResponse {
        $staff = Auth::user();

        return DB::transaction(function () use (
            $id,
            $staff,
            $auditLogService
        ) {
            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($room->status !== 'needs_cleaning') {
                throw ValidationException::withMessages([
                    'room' => 'Only rooms that need cleaning can be marked as available.',
                ]);
            }

            $oldStatus = $room->status;

            $room->update([
                'status' => 'available',
            ]);

            $auditLogService->record(
                $staff,
                'room_marked_available',
                'rooms',
                $room,
                'Room ' . $room->room_number . ' was cleaned, inspected, and marked as available.',
                [
                    'status' => $oldStatus,
                ],
                [
                    'status' => 'available',
                ]
            );

            return back()->with(
                'success',
                'Room ' . $room->room_number . ' is now available.'
            );
        }, 3);
    }
}
