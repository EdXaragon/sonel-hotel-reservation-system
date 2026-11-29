<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomMaintenance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomMaintenanceService
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function createTask(
        int $roomId,
        User $staff,
        string $type,
        ?string $description = null
    ): RoomMaintenance {
        $this->authorizeStaff($staff);

        if (!in_array($type, ['cleaning', 'maintenance'], true)) {
            throw ValidationException::withMessages([
                'type' => 'Invalid task type.',
            ]);
        }

        return DB::transaction(function () use (
            $roomId,
            $staff,
            $type,
            $description
        ) {
            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($roomId);

            if ($room->status === 'occupied') {
                throw ValidationException::withMessages([
                    'room' => 'Occupied rooms cannot receive maintenance tasks.',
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
                    'room' => 'Rooms with active reservations cannot receive maintenance tasks.',
                ]);
            }

            $activeTask = RoomMaintenance::where('room_id', $room->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->exists();

            if ($activeTask) {
                throw ValidationException::withMessages([
                    'room' => 'This room already has an active task.',
                ]);
            }

            $task = RoomMaintenance::create([
                'room_id' => $room->id,
                'staff_id' => $staff->id,
                'type' => $type,
                'description' => $description,
                'status' => 'pending',
            ]);

            $room->update([
                'status' => $type === 'cleaning'
                    ? 'needs_cleaning'
                    : 'under_maintenance',
            ]);

            $this->auditLogService->record(
                $staff,
                'room_task_created',
                'room_maintenance',
                $task,
                'Room cleaning or maintenance task created.'
            );

            return $task;
        }, 3);
    }

    public function startTask(
        int $taskId,
        User $staff
    ): RoomMaintenance {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use ($taskId, $staff) {
            $task = RoomMaintenance::query()
                ->lockForUpdate()
                ->findOrFail($taskId);

            if ($task->status !== 'pending') {
                throw ValidationException::withMessages([
                    'task' => 'Only pending tasks can be started.',
                ]);
            }

            $task->update([
                'status' => 'in_progress',
                'started_at' => now(),
            ]);

            $this->auditLogService->record(
                $staff,
                'room_task_started',
                'room_maintenance',
                $task,
                'Room task started.'
            );

            return $task->fresh();
        }, 3);
    }

    public function completeTask(
        int $taskId,
        User $staff
    ): RoomMaintenance {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use ($taskId, $staff) {
            $task = RoomMaintenance::query()
                ->lockForUpdate()
                ->findOrFail($taskId);

            if ($task->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'task' => 'Only tasks in progress can be completed.',
                ]);
            }

            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($task->room_id);

            $task->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $hasOtherActiveTasks = RoomMaintenance::where('room_id', $room->id)
                ->where('id', '!=', $task->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->exists();

            $hasActiveReservation = $room->reservations()
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'confirmed',
                    'checked_in',
                    'cancellation_requested',
                ])
                ->exists();

            if (
                !$hasOtherActiveTasks &&
                !$hasActiveReservation &&
                $room->status !== 'occupied'
            ) {
                $room->update([
                    'status' => 'available',
                ]);
            }

            $this->auditLogService->record(
                $staff,
                'room_task_completed',
                'room_maintenance',
                $task,
                'Room task completed.'
            );

            return $task->fresh();
        }, 3);
    }

    private function authorizeStaff(User $staff): void
    {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'Only staff and admin can manage room tasks.',
            ]);
        }
    }
}
