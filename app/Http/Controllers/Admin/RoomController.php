<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')
            ->latest()
            ->paginate(10);

        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.rooms.index', compact('rooms', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                'unique:rooms,room_number',
            ],
            'room_type_id' => [
                'required',
                'exists:room_types,id',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        Room::create($validated);

        return back()->with('success', 'Room created successfully.');
    }

    public function update(Request $request, int $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')->ignore($room->id),
            ],
            'room_type_id' => [
                'required',
                'exists:room_types,id',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($room, $validated) {

            $lockedRoom = Room::whereKey($room->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasReservationHistory = $lockedRoom->reservations()->exists();

            // Protect room identity when reservation records exist.
            if ($hasReservationHistory) {

                if ($lockedRoom->room_number !== $validated['room_number']) {
                    throw ValidationException::withMessages([
                        'room_number' => 'Room number cannot be changed because this room has reservation records.',
                    ]);
                }

                if ((int) $lockedRoom->room_type_id !== (int) $validated['room_type_id']) {
                    throw ValidationException::withMessages([
                        'room_type_id' => 'Room type cannot be changed because this room has reservation records.',
                    ]);
                }
            }

            // Check capacity against reservations that are still active.
            $activeReservations = $lockedRoom->reservations()
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'confirmed',
                    'checked_in',
                    'cancellation_requested',
                ]);

            $maximumGuestCount = (int) (
                $activeReservations->max('guest_count') ?? 0
            );

            if ((int) $validated['capacity'] < $maximumGuestCount) {
                throw ValidationException::withMessages([
                    'capacity' => "Room capacity cannot be lower than {$maximumGuestCount} because of an existing active reservation.",
                ]);
            }

            $lockedRoom->update($validated);
        });

        return back()->with('success', 'Room updated successfully.');
    }
}
