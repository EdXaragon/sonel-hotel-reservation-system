<?php

namespace Tests\Unit\Reports;

use App\Reports\StaffPaymentReport;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class StaffPaymentReportTest extends TestCase
{
    public function test_it_summarizes_staff_payments(): void
    {
        $payments = collect([
            (object) [
                'payment_method' => 'cash',
                'amount' => 500,
                'status' => 'verified',
            ],
            (object) [
                'payment_method' => 'gcash',
                'amount' => 300,
                'status' => 'pending',
            ],
            (object) [
                'payment_method' => 'bank_transfer',
                'amount' => 700,
                'status' => 'rejected',
            ],
            (object) [
                'payment_method' => 'gcash',
                'amount' => 200,
                'status' => 'verified',
            ],
        ]);

        $report = new StaffPaymentReport();

        $result = $report->summarize($payments);

        $this->assertSame(4, $result['total_payments']);
        $this->assertSame(1700.0, $result['total_amount']);
        $this->assertSame(700.0, $result['verified_amount']);

        $this->assertSame([
            'pending' => 1,
            'verified' => 2,
            'rejected' => 1,
        ], $result['status_counts']);

        $this->assertSame([
            'cash' => 1,
            'gcash' => 2,
            'bank_transfer' => 1,
        ], $result['method_counts']);
    }

    public function test_it_returns_zero_values_for_empty_payments(): void
    {
        $report = new StaffPaymentReport();

        $result = $report->summarize(new Collection());

        $this->assertSame(0, $result['total_payments']);
        $this->assertSame(0.0, $result['total_amount']);
        $this->assertSame(0.0, $result['verified_amount']);

        $this->assertSame([
            'pending' => 0,
            'verified' => 0,
            'rejected' => 0,
        ], $result['status_counts']);

        $this->assertSame([
            'cash' => 0,
            'gcash' => 0,
            'bank_transfer' => 0,
        ], $result['method_counts']);
    }
}
