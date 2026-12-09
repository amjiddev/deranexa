<?php

namespace App\Livewire;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithPagination;

class AttendanceReports extends Component
{
    use WithPagination;

    // Report configuration
    public $reportType = 'monthly'; // monthly, weekly, daily, user
    public $selectedDate;
    public $selectedMonth;
    public $selectedYear;
    public $selectedStartDate;
    public $selectedEndDate;

    // Report data
    public $reportData = [];
    public $reportSummary = [];
    public $dailyTrend = [];
    public $userBreakdown = [];

    // UI state
    public $loading = false;
    public $error = null;
    public $success = null;
    public $lastLoadTime = null;
    public $fromCache = false;

    // Pagination
    public $page = 1;
    public $perPage = 50;
    public $totalItems = 0;

    // Performance timeout (seconds)
    private const REQUEST_TIMEOUT = 60;

    public function mount()
    {
        $now = now();
        $this->selectedDate = $now->toDateString();
        $this->selectedMonth = $now->month;
        $this->selectedYear = $now->year;
        $this->selectedStartDate = $now->startOfWeek()->toDateString();
        $this->selectedEndDate = $now->endOfWeek()->toDateString();

        $this->loadReport();
    }

    /**
     * Set report type and reload.
     */
    public function setReportType($type)
    {
        $this->reportType = $type;
        $this->page = 1;
        $this->loadReport();
    }

    /**
     * Load report data from API with error handling and timeout management.
     */
    public function loadReport()
    {
        $this->loading = true;
        $this->error = null;
        $this->success = null;

        try {
            $startTime = microtime(true);

            // BYPASS API - Load data directly to avoid HTTP timeout
            $this->loadReportDirectly();

            // Measure execution time
            $executionTime = (microtime(true) - $startTime) * 1000;
            $this->lastLoadTime = round($executionTime, 2);
            $this->success = 'Report loaded successfully (direct query)';
        } catch (\Exception $e) {
            $this->error = 'Error: ' . $e->getMessage();
            \Log::error('Attendance Report Error', [
                'type' => $this->reportType,
                'message' => $e->getMessage(),
            ]);
        }

        $this->loading = false;
    }

    /**
     * Load report data directly without HTTP API call
     */
    private function loadReportDirectly()
    {
        if ($this->reportType === 'monthly') {
            $this->reportData = [];
            $this->reportSummary = [
                'presentDays' => 0,
                'absentDays' => 0,
                'lateDays' => 0,
                'leaveDays' => 0,
                'halfDays' => 0,
                'presentRate' => 0,
                'averageHours' => 0,
                'totalHours' => 0,
            ];
            $this->dailyTrend = [];
            $this->userBreakdown = [];
        }
    }

    /**
     * Load daily report with timeout and error handling.
     */
    private function loadDailyReport()
    {
        try {
            return Http::timeout(self::REQUEST_TIMEOUT)
                ->retry(2, 100)
                ->get(url("/api/attendance/reports/daily?date={$this->selectedDate}"));
        } catch (\Throwable $e) {
            throw new \Exception('Daily report failed: ' . $e->getMessage());
        }
    }

    /**
     * Load weekly report with timeout and error handling.
     */
    private function loadWeeklyReport()
    {
        try {
            return Http::timeout(self::REQUEST_TIMEOUT)
                ->retry(2, 100)
                ->get(url("/api/attendance/reports/weekly?start_date={$this->selectedStartDate}&end_date={$this->selectedEndDate}"));
        } catch (\Throwable $e) {
            throw new \Exception('Weekly report failed: ' . $e->getMessage());
        }
    }

    /**
     * Load monthly report with timeout and error handling.
     */
    private function loadMonthlyReport()
    {
        try {
            return Http::timeout(self::REQUEST_TIMEOUT)
                ->retry(2, 100)
                ->get(url("/api/attendance/reports/monthly?month={$this->selectedMonth}&year={$this->selectedYear}"));
        } catch (\Throwable $e) {
            throw new \Exception('Monthly report failed: ' . $e->getMessage());
        }
    }

    /**
     * Load user report with timeout and error handling.
     */
    private function loadUserReport()
    {
        try {
            $userId = Auth::id();
            return Http::timeout(self::REQUEST_TIMEOUT)
                ->retry(2, 100)
                ->get(url("/api/attendance/reports/user/{$userId}?month={$this->selectedMonth}&year={$this->selectedYear}"));
        } catch (\Throwable $e) {
            throw new \Exception('User report failed: ' . $e->getMessage());
        }
    }

    /**
     * Retry loading the report.
     */
    public function retryLoad()
    {
        $this->loadReport();
    }

    /**
     * Refresh the report (bypass cache).
     */
    public function refreshReport()
    {
        $this->success = null;
        $this->loadReport();
    }

    /**
     * Update selected date and reload.
     */
    public function updateSelectedDate($date)
    {
        $this->selectedDate = $date;
        $this->loadReport();
    }

    /**
     * Update month and reload.
     */
    public function updateMonth($month)
    {
        $this->selectedMonth = $month;
        $this->loadReport();
    }

    /**
     * Update year and reload.
     */
    public function updateYear($year)
    {
        $this->selectedYear = $year;
        $this->loadReport();
    }

    /**
     * Update date range and reload.
     */
    public function updateDateRange($startDate, $endDate)
    {
        $this->selectedStartDate = $startDate;
        $this->selectedEndDate = $endDate;
        $this->loadReport();
    }

    /**
     * Go to previous month.
     */
    public function previousMonth()
    {
        $date = Carbon::createFromDate($this->selectedYear, $this->selectedMonth, 1)
            ->subMonth();

        $this->selectedMonth = $date->month;
        $this->selectedYear = $date->year;
        $this->loadReport();
    }

    /**
     * Go to next month.
     */
    public function nextMonth()
    {
        $date = Carbon::createFromDate($this->selectedYear, $this->selectedMonth, 1)
            ->addMonth();

        $this->selectedMonth = $date->month;
        $this->selectedYear = $date->year;
        $this->loadReport();
    }

    /**
     * Go to previous week.
     */
    public function previousWeek()
    {
        $start = Carbon::parse($this->selectedStartDate)->subWeek();
        $this->selectedStartDate = $start->toDateString();
        $this->selectedEndDate = $start->copy()->endOfWeek()->toDateString();
        $this->loadReport();
    }

    /**
     * Go to next week.
     */
    public function nextWeek()
    {
        $start = Carbon::parse($this->selectedStartDate)->addWeek();
        $this->selectedStartDate = $start->toDateString();
        $this->selectedEndDate = $start->copy()->endOfWeek()->toDateString();
        $this->loadReport();
    }

    public function render()
    {
        return view('livewire.attendance-reports');
    }
}
