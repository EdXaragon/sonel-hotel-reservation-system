<?php

namespace Tests\Unit\Reports;

use App\Reports\GuestReservationReport;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class GuestReservationReportTest extends TestCase
{
    public function test_it_counts_guest_reservations_by_status(): void
    {
        $reservations = collect([
            (object) ['status' => 'pending'],
            (object) ['status' => 'pending'],
            (object) ['status' => 'approved'],
            (object) ['status' => 'confirmed'],
            (object) ['status' => 'checked_in'],
            (object) ['status' => 'checked_out'],
            (object) ['status' => 'cancellation_requested'],
            (object) ['status' => 'cancelled'],
            (object) ['status' => 'rejected'],
        ]);

        $report = new GuestReservationReport();

        $result = $report->summarize($reservations);

        $this->assertSame(9, $result['total_reservations']);
        $this->assertSame(2, $result['pending']);
        $this->assertSame(1, $result['approved']);
        $this->assertSame(1, $result['confirmed']);
        $this->assertSame(1, $result['checked_in']);
        $this->assertSame(1, $result['checked_out']);
        $this->assertSame(1, $result['cancellation_requested']);
        $this->assertSame(1, $result['cancelled']);
        $this->assertSame(1, $result['rejected']);
    }

    public function test_it_returns_zero_counts_when_there_are_no_reservations(): void
    {
        $report = new GuestReservationReport();

        $result = $report->summarize(new Collection());

        $this->assertSame(0, $result['total_reservations']);
        $this->assertSame(0, $result['pending']);
        $this->assertSame(0, $result['approved']);
        $this->assertSame(0, $result['confirmed']);
        $this->assertSame(0, $result['checked_in']);
        $this->assertSame(0, $result['checked_out']);
        $this->assertSame(0, $result['cancellation_requested']);
        $this->assertSame(0, $result['cancelled']);
        $this->assertSame(0, $result['rejected']);
    }
}
