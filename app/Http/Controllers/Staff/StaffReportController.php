<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class StaffReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index(Request $request)
    {
        $days = (int) $request->query('periode', 30);
        if (!in_array($days, [7, 30, 90])) {
            $days = 30;
        }

        $reportData = $this->reportService->getReportChartsData($days);

        return view('staff.reports.index', compact('reportData', 'days'));
    }
}
