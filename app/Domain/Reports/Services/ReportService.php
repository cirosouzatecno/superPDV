<?php

namespace App\Domain\Reports\Services;

use Illuminate\Support\Collection;

class ReportService
{
    public function salesSummary(array $filters = []): Collection
    {
        return collect([
            'filters' => $filters,
            'total_sales' => 0,
            'total_amount_cents' => 0,
        ]);
    }
}
