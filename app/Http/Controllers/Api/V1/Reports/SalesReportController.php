<?php

namespace App\Http\Controllers\Api\V1\Reports;

use App\Domain\Reports\Services\ReportService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $data = $request->only(['from', 'to', 'store_id']);

        return response()->json(['data' => $this->reports->salesSummary($data)]);
    }
}
