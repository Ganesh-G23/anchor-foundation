<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\OurInitiative;
use App\Models\InitiativesExpenses;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $dateRange = $request->get('date_range');
            $fromDate = $request->get('from_date');
            $toDate = $request->get('to_date');

            $from = $to = null;

            if ($dateRange) {
                switch ($dateRange) {
                    case 'today':
                        $from = now()->toDateString();
                        $to   = now()->toDateString();
                        break;

                    case 'yesterday':
                        $from = now()->subDay()->toDateString();
                        $to   = $from;
                        break;

                    case 'last_seven_days':
                        $from = now()->subDays(7)->toDateString();
                        $to   = now()->toDateString();
                        break;

                    case 'this_month':
                        $from = now()->startOfMonth()->toDateString();
                        $to   = now()->endOfMonth()->toDateString();
                        break;

                    case 'last_month':
                        $from = now()->subMonth()->startOfMonth()->toDateString();
                        $to   = now()->subMonth()->endOfMonth()->toDateString();
                        break;

                    case 'this_year':
                        $from = now()->startOfYear()->toDateString();
                        $to   = now()->endOfYear()->toDateString();
                        break;

                    case 'last_year':
                        $from = now()->subYear()->startOfYear()->toDateString();
                        $to   = now()->subYear()->endOfYear()->toDateString();
                        break;

                    case 'lifetime':
                        $from = null;
                        $to   = null;
                        break;

                    case 'custom':
                        $from = $fromDate;
                        $to   = $toDate;
                        break;
                }
            }

            $totalDonationCount = Donation::when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })->count();

            $totalDonationAmount = Donation::when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })->sum('donation_amount');

            $todayDonationCount = Donation::whereDate('created_at', today())->count();

            $weekDonationCount = Donation::whereBetween(
                'created_at',
                [now()->startOfWeek(), now()->endOfWeek()]
            )->count();

            $monthDonationCount = Donation::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            $todayDonationAmount = Donation::whereDate('created_at', today())
            ->sum('donation_amount');
            
            $weekDonationAmount = Donation::whereBetween(
                'created_at',
                [now()->startOfWeek(), now()->endOfWeek()]
            )->sum('donation_amount');
            
            $monthDonationAmount = Donation::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('donation_amount');

            // Get today / week / month donation charts
            $donationCharts = $this->getDonationCharts();

            $data = [
                'total_donation' => [
                    'count' => $totalDonationCount,
                    'amount' => $totalDonationAmount,
                ],
                'today_donation' => [
                    'count' => $todayDonationCount,
                    'amount' => $todayDonationAmount,
                ],
            
                'week_donation' => [
                    'count' => $weekDonationCount,
                    'amount' => $weekDonationAmount,
                ],
            
                'month_donation' => [
                    'count' => $monthDonationCount,
                    'amount' => $monthDonationAmount,
                ],
                'donation_charts' => $donationCharts,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    private function getChartData($from = null, $to = null)
    {
        // Get all donations grouped by date
        $allDonationsQuery = Donation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date');

        // Get cause donations grouped by date
        $causeDonationsQuery = Donation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->where('donation_type_id', 1)
            ->when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date');

        // Get initiative donations grouped by date
        $initiativeDonationsQuery = Donation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->where('donation_type_id', 2)
            ->when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date');

        // Get initiative expenses grouped by date
        $initiativeExpensesQuery = InitiativesExpenses::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(amount) as total')
        )
            ->when($from, function ($query) use ($from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date');

        $allDonations = $allDonationsQuery->get()->keyBy('date');
        $causeDonations = $causeDonationsQuery->get()->keyBy('date');
        $initiativeDonations = $initiativeDonationsQuery->get()->keyBy('date');
        $initiativeExpenses = $initiativeExpensesQuery->get()->keyBy('date');

        // Get all unique dates
        $allDates = collect()
            ->merge($allDonations->keys())
            ->merge($initiativeExpenses->keys())
            ->unique()
            ->sort()
            ->values();

        // Build chart data arrays
        $allData = [];
        $causeData = [];
        $initiativeData = [];

        foreach ($allDates as $date) {
            $formattedDate = Carbon::parse($date)->format('d M Y');

            // All data
            $allDonationAmount = $allDonations->get($date);
            $allExpenseAmount = $initiativeExpenses->get($date);

            $allData[] = [
                'date' => $formattedDate,
                'donation' => (float) ($allDonationAmount ? $allDonationAmount->total : 0),
                'expense' => (float) ($allExpenseAmount ? $allExpenseAmount->total : 0),
            ];

            // Cause data (only donations, no expenses for causes)
            if ($causeDonations->has($date)) {
                $causeData[] = [
                    'date' => $formattedDate,
                    'donation' => (float) $causeDonations->get($date)->total,
                    'expense' => 0,
                ];
            }

            // Initiative data
            if ($initiativeDonations->has($date) || $initiativeExpenses->has($date)) {
                $initiativeDonationAmount = $initiativeDonations->get($date);
                $initiativeExpenseAmount = $initiativeExpenses->get($date);

                $initiativeData[] = [
                    'date' => $formattedDate,
                    'donation' => (float) ($initiativeDonationAmount ? $initiativeDonationAmount->total : 0),
                    'expense' => (float) ($initiativeExpenseAmount ? $initiativeExpenseAmount->total : 0),
                ];
            }
        }

        return [
            'all' => $allData,
            'cause' => $causeData,
            'initiative' => $initiativeData,
        ];
    }

    private function getDonationCharts()
    {
        return [
            'today' => $this->getTodayChart(),
            'week'  => $this->getWeekChart(),
            'month' => $this->getMonthChart(),
        ];
    }

    private function getTodayChart()
    {
        // Group today's donations by hour (0 - 23)
        $rows = Donation::select(
            DB::raw('HOUR(created_at) as hour'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->whereDate('created_at', today())
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');

        $data = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $row = $rows->get($hour);
            $data[] = [
                'label'  => sprintf('%02d:00', $hour),
                'count'  => (int) ($row ? $row->count : 0),
                'amount' => (float) ($row ? $row->total : 0),
            ];
        }

        return $data;
    }

    private function getWeekChart()
    {
        // Group this week's donations by day (Mon - Sun)
        $start = now()->startOfWeek();
        $end   = now()->endOfWeek();

        $rows = Donation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->whereBetween('created_at', [$start, $end])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $data = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->toDateString();
            $row = $rows->get($key);
            $data[] = [
                'label'  => $date->format('D, d M'),
                'count'  => (int) ($row ? $row->count : 0),
                'amount' => (float) ($row ? $row->total : 0),
            ];
        }

        return $data;
    }

    private function getMonthChart()
    {
        // Group this month's donations by day
        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();

        $rows = Donation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(donation_amount) as total')
        )
            ->whereBetween('created_at', [$start, $end])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $data = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->toDateString();
            $row = $rows->get($key);
            $data[] = [
                'label'  => $date->format('d M'),
                'count'  => (int) ($row ? $row->count : 0),
                'amount' => (float) ($row ? $row->total : 0),
            ];
        }

        return $data;
    }
}
