<?php

namespace App\Reports;

use Illuminate\Support\Collection;

class StaffPaymentReport
{
    public function summarize(Collection $payments): array
    {
        $statuses = [
            'pending',
            'verified',
            'rejected',
        ];

        $methods = [
            'cash',
            'gcash',
            'bank_transfer',
        ];

        $statusCounts = [];
        foreach ($statuses as $status) {
            $statusCounts[$status] = $payments
                ->where('status', $status)
                ->count();
        }

        $methodCounts = [];
        foreach ($methods as $method) {
            $methodCounts[$method] = $payments
                ->where('payment_method', $method)
                ->count();
        }

        return [
            'total_payments' => $payments->count(),
            'total_amount' => round((float) $payments->sum('amount'), 2),
            'verified_amount' => round(
                (float) $payments
                    ->where('status', 'verified')
                    ->sum('amount'),
                2
            ),
            'status_counts' => $statusCounts,
            'method_counts' => $methodCounts,
        ];
    }
}