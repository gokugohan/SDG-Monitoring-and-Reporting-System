<?php

namespace App\Livewire\Admin;

use App\Models\Sdg;
use App\Models\Indicator;
use App\Models\DataPoint;
use App\Models\Organization;
use App\Models\User;
use Livewire\Component;

class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_sdgs' => Sdg::count(),
            'total_indicators' => Indicator::count(),
            'total_data_points' => DataPoint::count(),
            'total_organizations' => Organization::count(),
            'total_users' => User::count(),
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

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'indicatorsMissingData' => $indicatorsMissingData,
            'recentDataPoints' => $recentDataPoints,
            'statusDistribution' => $statusDistribution,
        ])->layout('layouts.dashboard');
    }
}
