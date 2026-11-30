<?php

namespace App\Reports;

use App\Models\Room;
use Illuminate\Support\Collection;

class AdminRoomReport
{
    /**
     * Generate a summary of all hotel rooms by status.
     */
    public function generate(): array
    {
        $rooms = Room::query()
            ->select(['id', 'room_number', 'status', 'capacity'])
            ->get();

        return $this->summarize($rooms);
    }

    /**
     * Summarize room records using their current status.
     */
    public function summarize(Collection $rooms): array
    {
        $statuses = [
            'available',
            'occupied',
            'needs_cleaning',
            'under_maintenance',
        ];

        $summary = [
            'total_rooms' => $rooms->count(),
        ];

        foreach ($statuses as $status) {
            $summary[$status] = $rooms
                ->where('status', $status)
                ->count();
        }

        return $summary;
    }
}
