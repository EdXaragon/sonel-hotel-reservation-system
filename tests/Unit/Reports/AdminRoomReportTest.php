<?php

namespace Tests\Unit\Reports;

use App\Reports\AdminRoomReport;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class AdminRoomReportTest extends TestCase
{
    public function test_it_counts_rooms_by_status(): void
    {
        $rooms = collect([
            (object) ['status' => 'available'],
            (object) ['status' => 'available'],
            (object) ['status' => 'occupied'],
            (object) ['status' => 'needs_cleaning'],
            (object) ['status' => 'under_maintenance'],
        ]);

        $report = new AdminRoomReport();

        $result = $report->summarize($rooms);

        $this->assertSame(5, $result['total_rooms']);
        $this->assertSame(2, $result['available']);
        $this->assertSame(1, $result['occupied']);
        $this->assertSame(1, $result['needs_cleaning']);
        $this->assertSame(1, $result['under_maintenance']);
    }

    public function test_it_returns_zero_counts_when_there_are_no_rooms(): void
    {
        $report = new AdminRoomReport();

        $result = $report->summarize(new Collection());

        $this->assertSame(0, $result['total_rooms']);
        $this->assertSame(0, $result['available']);
        $this->assertSame(0, $result['occupied']);
        $this->assertSame(0, $result['needs_cleaning']);
        $this->assertSame(0, $result['under_maintenance']);
    }
}
