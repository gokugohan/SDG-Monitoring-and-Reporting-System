<?php

namespace App\Services;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\Sdg;

class DashboardChartService
{
    public function getAdminChartData(): array
    {
        return [
            'radar' => $this->getSdgRadarData(),
            'statusDoughnut' => $this->getStatusDistribution(),
            'monthlySubmissions' => $this->getMonthlySubmissions(),
            'topBottomIndicators' => $this->getTopBottomIndicators(),
        ];
    }

    public function getContributorChartData(int $organizationId): array
    {
        return [
            'submissionActivity' => $this->getOrgSubmissionActivity($organizationId),
            'indicatorPerformance' => $this->getOrgIndicatorPerformance($organizationId),
        ];
    }

    private function getSdgRadarData(): array
    {
        $sdgs = Sdg::orderBy('number')->get();
        return [
            'labels' => $sdgs->map(fn($s) => "SDG {$s->number}")->toArray(),
            'data' => $sdgs->map(fn($s) => round($s->composite_score ?? 0, 1))->toArray(),
            'colors' => $sdgs->map(fn($s) => $s->color_code)->toArray(),
        ];
    }

    private function getStatusDistribution(): array
    {
        $distribution = Indicator::with('status')
            ->get()
            ->groupBy(fn($i) => $i->status?->name ?? 'No Status')
            ->map->count();

        $colorMap = [
            'SDG Achieved' => '#28a745',
            'Challenges Remain' => '#ffc107',
            'Significant Challenges' => '#fd7e14',
            'Major Challenges' => '#dc3545',
            'No Data' => '#6c757d',
            'No Status' => '#adb5bd',
        ];

        return [
            'labels' => $distribution->keys()->toArray(),
            'data' => $distribution->values()->toArray(),
            'colors' => $distribution->keys()->map(fn($k) => $colorMap[$k] ?? '#adb5bd')->toArray(),
        ];
    }

    private function getMonthlySubmissions(): array
    {
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = DataPoint::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $months->push([
                'label' => $date->format('M Y'),
                'count' => $count,
            ]);
        }

        return [
            'labels' => $months->pluck('label')->toArray(),
            'data' => $months->pluck('count')->toArray(),
        ];
    }

    private function getTopBottomIndicators(): array
    {
        $indicators = Indicator::with('sdg')
            ->whereNotNull('progress_to_target')
            ->orderBy('progress_to_target', 'desc')
            ->get();

        $top5 = $indicators->take(5);
        $bottom5 = $indicators->reverse()->take(5)->reverse();

        return [
            'top' => [
                'labels' => $top5->map(fn($i) => $i->code)->toArray(),
                'data' => $top5->map(fn($i) => round($i->progress_to_target, 1))->toArray(),
            ],
            'bottom' => [
                'labels' => $bottom5->map(fn($i) => $i->code)->toArray(),
                'data' => $bottom5->map(fn($i) => round($i->progress_to_target, 1))->toArray(),
            ],
        ];
    }

    private function getOrgSubmissionActivity(int $organizationId): array
    {
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = DataPoint::where('organization_id', $organizationId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $months->push([
                'label' => $date->format('M Y'),
                'count' => $count,
            ]);
        }

        return [
            'labels' => $months->pluck('label')->toArray(),
            'data' => $months->pluck('count')->toArray(),
        ];
    }

    private function getOrgIndicatorPerformance(int $organizationId): array
    {
        $indicators = Indicator::with('status')
            ->whereHas('organizations', fn($q) => $q->where('organization_id', $organizationId))
            ->whereNotNull('progress_to_target')
            ->orderBy('progress_to_target', 'desc')
            ->limit(10)
            ->get();

        return [
            'labels' => $indicators->map(fn($i) => $i->code)->toArray(),
            'data' => $indicators->map(fn($i) => round($i->progress_to_target, 1))->toArray(),
        ];
    }
}
