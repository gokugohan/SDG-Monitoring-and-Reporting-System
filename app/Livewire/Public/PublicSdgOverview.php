<?php

namespace App\Livewire\Public;

use App\Models\Sdg;
use App\Models\Municipality;
use App\Models\DataPoint;
use Livewire\Component;

class PublicSdgOverview extends Component
{
    public $selectedYear;
    public $mapView = 'map'; // 'map' or 'table'

    public function mount()
    {
        $this->selectedYear = DataPoint::approved()->max('year') ?? date('Y');
    }

    public function render()
    {
        // --- Available years ---
        $availableYears = DataPoint::approved()
            ->distinct()
            ->orderBy('year')
            ->pluck('year')
            ->values();

        if ($availableYears->isNotEmpty() && !$availableYears->contains($this->selectedYear)) {
            $this->selectedYear = $availableYears->last();
        }

        // --- Load SDGs ---
        $sdgs = Sdg::withCount('indicators')->with('indicators')->orderBy('number')->get();

        // --- Load all approved DataPoints for current + previous year in one query ---
        $yearDataPoints = DataPoint::approved()
            ->whereIn('year', [$this->selectedYear, $this->selectedYear - 1])
            ->with('indicator')
            ->get();

        $currentYearDPs = $yearDataPoints->where('year', $this->selectedYear);
        $prevYearDPs    = $yearDataPoints->where('year', $this->selectedYear - 1);

        // --- Year-aware SDG composite scores ---
        $sdgCurrentBuckets = [];
        $sdgPrevBuckets    = [];

        foreach ($currentYearDPs as $dp) {
            $sdgId = $dp->indicator?->sdg_id;
            if (!$sdgId) continue;
            $score = $dp->progress_score !== null ? min(100, $dp->progress_score) : null;
            if ($score === null) continue;
            $sdgCurrentBuckets[$sdgId][] = $score;
        }
        foreach ($prevYearDPs as $dp) {
            $sdgId = $dp->indicator?->sdg_id;
            if (!$sdgId) continue;
            $score = $dp->progress_score !== null ? min(100, $dp->progress_score) : null;
            if ($score === null) continue;
            $sdgPrevBuckets[$sdgId][] = $score;
        }

        foreach ($sdgs as $sdg) {
            $scores     = $sdgCurrentBuckets[$sdg->id] ?? [];
            $prevScores = $sdgPrevBuckets[$sdg->id] ?? [];

            $sdg->score          = empty($scores) ? null : round(array_sum($scores) / count($scores), 1);
            $sdg->prevScore      = empty($prevScores) ? null : round(array_sum($prevScores) / count($prevScores), 1);
            $sdg->scoreColor     = $sdg->score !== null ? $this->getScoreColor($sdg->score) : '#9CA3AF';
            $sdg->prevScoreColor = $sdg->prevScore !== null ? $this->getScoreColor($sdg->prevScore) : '#9CA3AF';
        }

        $sdgChartData = $sdgs->map(fn($s) => [
            'label'     => 'SDG ' . $s->number,
            'score'     => $s->score,
            'prevScore' => $s->prevScore,
            'color'     => $s->scoreColor,
            'prevColor' => $s->prevScoreColor,
            'url'       => route('public.sdgs.detail', $s),
        ])->values();

        // --- Municipality × SDG score matrix (for Table view) ---
        $rawMatrix = [];
        foreach ($currentYearDPs as $dp) {
            $municId = $dp->municipality_id;
            $sdgId   = $dp->indicator?->sdg_id;
            if (!$sdgId) continue;
            $score = $dp->progress_score !== null ? min(100, $dp->progress_score) : null;
            if ($score === null) continue;
            $rawMatrix[$municId][$sdgId][] = $score;
        }
        $sdgMatrix = [];
        foreach ($rawMatrix as $municId => $sdgData) {
            foreach ($sdgData as $sdgId => $scores) {
                $sdgMatrix[$municId][$sdgId] = round(array_sum($scores) / count($scores), 1);
            }
        }

        // --- Municipality Rankings ---
        $municipalities = Municipality::all();

        $municipalityData = $municipalities->map(function ($m) use ($currentYearDPs, $prevYearDPs) {
            $mCurrentDPs = $currentYearDPs->where('municipality_id', $m->id);
            $mPrevDPs    = $prevYearDPs->where('municipality_id', $m->id);

            $scores = $mCurrentDPs
                ->map(fn($dp) => $dp->progress_score !== null ? min(100, $dp->progress_score) : null)
                ->filter(fn($s) => $s !== null);
            $currentScore = $scores->isEmpty() ? null : round($scores->average(), 1);

            $prevScores = $mPrevDPs
                ->map(fn($dp) => $dp->progress_score !== null ? min(100, $dp->progress_score) : null)
                ->filter(fn($s) => $s !== null);
            $previousScore = $prevScores->isEmpty() ? null : round($prevScores->average(), 1);

            $trend = ($currentScore !== null && $previousScore !== null)
                ? round($currentScore - $previousScore, 1)
                : null;

            return [
                'id'               => $m->id,
                'name'             => $m->name,
                'code'             => $m->code,
                'score'            => $currentScore,
                'previousScore'    => $previousScore,
                'trend'            => $trend,
                'trendDirection'   => $trend === null ? 'stable' : ($trend > 0 ? 'up' : ($trend < 0 ? 'down' : 'stable')),
                'performanceLabel' => $currentScore !== null ? $this->getPerformanceLabel($currentScore) : 'No Data',
                'performanceColor' => $currentScore !== null ? $this->getScoreColor($currentScore) : '#9CA3AF',
                'colorClass'       => $currentScore !== null ? $this->getColorClass($currentScore) : 'bg-gray-200',
                'badgeClass'       => $currentScore !== null ? $this->getBadgeClass($currentScore) : 'bg-gray-50 text-gray-600 ring-gray-500/20',
            ];
        });

        $rankedMunicipalities = $municipalityData
            ->filter(fn($m) => $m['score'] !== null)
            ->sortByDesc('score')
            ->values()
            ->map(function ($m, $idx) {
                $m['rank'] = $idx + 1;
                return $m;
            });

        $unranked          = $municipalityData->filter(fn($m) => $m['score'] === null)->values();
        $allMunicipalities = $rankedMunicipalities->concat($unranked);
        $nationalAverage   = $rankedMunicipalities->isEmpty() ? 0 : round($rankedMunicipalities->avg('score'), 1);

        $achieverCount    = $rankedMunicipalities->filter(fn($m) => $m['score'] >= 85)->count();
        $challengesCount  = $rankedMunicipalities->filter(fn($m) => $m['score'] >= 65 && $m['score'] < 85)->count();
        $significantCount = $rankedMunicipalities->filter(fn($m) => $m['score'] >= 50 && $m['score'] < 65)->count();
        $majorCount       = $rankedMunicipalities->filter(fn($m) => $m['score'] < 50)->count();

        $mapData = $allMunicipalities->map(fn($m) => [
            'name'  => $m['name'],
            'code'  => $m['code'],
            'score' => $m['score'],
            'label' => $m['performanceLabel'],
            'color' => $m['performanceColor'],
            'rank'  => $m['rank'] ?? null,
        ])->values();

        $this->dispatch('overview-map-updated', mapData: $mapData);

        return view('livewire.public.public-sdg-overview', [
            'sdgs'             => $sdgs,
            'sdgChartData'     => $sdgChartData,
            'sdgMatrix'        => $sdgMatrix,
            'municipalities'   => $allMunicipalities,
            'mapData'          => $mapData,
            'nationalAverage'  => $nationalAverage,
            'achieverCount'    => $achieverCount,
            'challengesCount'  => $challengesCount,
            'significantCount' => $significantCount,
            'majorCount'       => $majorCount,
            'availableYears'   => $availableYears,
        ]);
    }

    private function getPerformanceLabel(float $score): string
    {
        if ($score >= 85) return 'SDG Achieved';
        if ($score >= 65) return 'Challenges Remain';
        if ($score >= 50) return 'Significant Challenges';
        return 'Major Challenges';
    }

    private function getScoreColor(float $score): string
    {
        if ($score >= 85) return '#28a745';
        if ($score >= 65) return '#ffc107';
        if ($score >= 50) return '#fd7e14';
        return '#dc3545';
    }

    private function getColorClass(float $score): string
    {
        if ($score >= 85) return 'bg-sdg-achieved';
        if ($score >= 65) return 'bg-sdg-challenges';
        if ($score >= 50) return 'bg-sdg-significant';
        return 'bg-sdg-major';
    }

    private function getBadgeClass(float $score): string
    {
        if ($score >= 85) return 'bg-green-50 text-green-700 ring-green-600/20';
        if ($score >= 65) return 'bg-yellow-50 text-yellow-700 ring-yellow-600/20';
        if ($score >= 50) return 'bg-orange-50 text-orange-700 ring-orange-600/20';
        return 'bg-red-50 text-red-700 ring-red-600/20';
    }
}
