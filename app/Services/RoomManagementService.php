<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomMaintenance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomManagementService
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function updateRoomStatus(
        int $roomId,
        User $staff,
        string $status
    ): Room {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'You are not authorized to manage rooms.',
            ]);
        }

        if (!in_array($status, [
            'available',
            'occupied',
            'needs_cleaning',
            'under_maintenance',
        ], true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid room status.',
            ]);
        }

        return DB::transaction(function () use (
            $roomId,
            $staff,
            $status
        ) {
            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($roomId);

            if (in_array($status, [
                'needs_cleaning',
                'under_maintenance',
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Create a room maintenance task to change this status.',
                ]);
            }

            if ($status === 'occupied') {
                $hasCheckedInReservation = $room->reservations()
                    ->where('status', 'checked_in')
                    ->exists();

                if (!$hasCheckedInReservation) {
                    throw ValidationException::withMessages([
                        'status' => 'A room can only be marked occupied when a guest has checked in.',
                    ]);
                }
            }

            if ($status === 'available') {
                if ($room->status === 'occupied') {
                    throw ValidationException::withMessages([
                        'status' => 'An occupied room must complete its check-out process first.',
                    ]);
                }

                $hasActiveReservation = $room->reservations()
                    ->whereIn('status', [
                        'pending',
                        'approved',
                        'confirmed',
                        'checked_in',
                        'cancellation_requested',
                    ])
                    ->exists();

                if ($hasActiveReservation) {
                    throw ValidationException::withMessages([
                        'status' => 'A room with an active reservation cannot be marked available.',
                    ]);
                }

                $hasActiveTask = RoomMaintenance::where('room_id', $room->id)
                    ->whereIn('status', ['pending', 'in_progress'])
                    ->exists();

                if ($hasActiveTask) {
                    throw ValidationException::withMessages([
                        'status' => 'Complete all room maintenance tasks before making this room available.',
                    ]);
                }
            }

            if ($room->status === $status) {
                return $room;
            }

            $oldStatus = $room->status;

            $room->update([
                'status' => $status,
            ]);

            $this->auditLogService->record(
                $staff,
                'room_status_updated',
                'rooms',
                $room,
                'Room status was updated.',
                ['status' => $oldStatus],
                ['status' => $status]
            );

            return $room->fresh();
        }, 3);
    }
}
