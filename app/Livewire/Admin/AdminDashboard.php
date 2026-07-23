<?php

namespace App\Livewire\Admin;

use App\Models\Sdg;
use App\Models\Indicator;
use App\Models\DataPoint;
use App\Models\Organization;
use App\Models\User;
use App\Services\DashboardChartService;
use Livewire\Component;

class AdminDashboard extends Component
{
    public function render()
    {
        $thisMonth = DataPoint::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $lastMonth = DataPoint::whereYear('created_at', now()->subMonthNoOverflow()->year)
            ->whereMonth('created_at', now()->subMonthNoOverflow()->month)
            ->count();
        $dataPointsTrend = $lastMonth > 0
            ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1)
            : ($thisMonth > 0 ? 100.0 : 0.0);

        $newUsersThisMonth = User::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $approvedCount = DataPoint::where('approval_status', 'approved')->count();
        $totalReviewed = DataPoint::whereIn('approval_status', ['approved', 'rejected'])->count();
        $approvalRate = $totalReviewed > 0 ? round(($approvedCount / $totalReviewed) * 100, 1) : null;

        $stats = [
            'total_sdgs' => Sdg::count(),
            'total_indicators' => Indicator::count(),
            'total_data_points' => DataPoint::count(),
            'total_organizations' => Organization::count(),
            'total_users' => User::count(),
            'pending_approvals' => DataPoint::where('approval_status', 'submitted')->count(),
            'data_points_trend' => $dataPointsTrend,
            'new_users_this_month' => $newUsersThisMonth,
            'approval_rate' => $approvalRate,
        ];

        // Indicators missing recent data (no data in last 2 years)
        $currentYear = date('Y');
        $indicatorsMissingData = Indicator::with('sdg')
            ->whereDoesntHave('dataPoints', function ($query) use ($currentYear) {
                $query->where('year', '>=', $currentYear - 2);
            })
            ->limit(10)
            ->get();

        // Recent data points
        $recentDataPoints = DataPoint::with(['indicator.sdg', 'organization'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Indicator status distribution
        $statusDistribution = Indicator::with('status')
            ->get()
            ->groupBy('status.name')
            ->map(function ($group) {
                return $group->count();
            });

        // Top contributing organizations by submission volume
        $topOrganizations = Organization::withCount('dataPoints')
            ->orderByDesc('data_points_count')
            ->limit(5)
            ->get();

        // Most reported indicators by submission volume
        $topIndicators = Indicator::with('sdg')
            ->withCount('dataPoints')
            ->orderByDesc('data_points_count')
            ->limit(5)
            ->get();

        // National composite score (reused from the public overview)
        $globalScore = Sdg::getGlobalCompositeScore();
        $globalLabel = Sdg::getGlobalPerformanceLabel();
        $globalColorClass = Sdg::getGlobalPerformanceColorClass();

        // Chart data
        $chartService = new DashboardChartService();
        $chartData = $chartService->getAdminChartData();

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'indicatorsMissingData' => $indicatorsMissingData,
            'recentDataPoints' => $recentDataPoints,
            'statusDistribution' => $statusDistribution,
            'topOrganizations' => $topOrganizations,
            'topIndicators' => $topIndicators,
            'globalScore' => $globalScore,
            'globalLabel' => $globalLabel,
            'globalColorClass' => $globalColorClass,
            'chartData' => $chartData,
        ])->layout('layouts.dashboard');
    }
}
