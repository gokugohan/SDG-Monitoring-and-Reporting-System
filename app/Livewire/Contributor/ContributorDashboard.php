<?php

namespace App\Livewire\Contributor;

use App\Models\Indicator;
use App\Models\DataPoint;
use App\Services\DashboardChartService;
use Livewire\Component;

class ContributorDashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        // Get indicators assigned to contributor's organization
        $assignedIndicators = Indicator::with([
            'sdg',
            'status',
            'dataPoints' => function ($query) {
                $query->latest('year')->limit(1);
            }
        ])
            ->whereHas('organizations', function ($query) use ($user) {
                $query->where('organization_id', $user->organization_id);
            })
            ->get();

        // Indicators missing recent data
        $currentYear = date('Y');
        $indicatorsMissingData = $assignedIndicators->filter(function ($indicator) use ($currentYear) {
            $latestDataPoint = $indicator->dataPoints->first();
            return !$latestDataPoint || $latestDataPoint->year < ($currentYear - 1);
        });

        // Recent submissions by this organization
        $recentSubmissions = DataPoint::with(['indicator.sdg'])
            ->where('organization_id', $user->organization_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $stats = [
            'assigned_indicators' => $assignedIndicators->count(),
            'missing_data' => $indicatorsMissingData->count(),
            'recent_submissions' => $recentSubmissions->count(),
        ];

        // Chart data
        $chartService = new DashboardChartService();
        $chartData = $user->organization_id
            ? $chartService->getContributorChartData($user->organization_id)
            : ['submissionActivity' => ['labels' => [], 'data' => []], 'indicatorPerformance' => ['labels' => [], 'data' => []]];

        return view('livewire.contributor.contributor-dashboard', [
            'stats' => $stats,
            'assignedIndicators' => $assignedIndicators,
            'indicatorsMissingData' => $indicatorsMissingData,
            'recentSubmissions' => $recentSubmissions,
            'chartData' => $chartData,
        ])->layout('layouts.dashboard');
    }
}
