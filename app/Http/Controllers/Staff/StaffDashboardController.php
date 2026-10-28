<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ReportService;

class StaffDashboardController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        $metrics = $this->reportService->getDashboardMetrics();
        return view('staff.dashboard', compact('metrics'));
    }
}
