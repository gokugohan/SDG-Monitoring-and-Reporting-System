<?php

namespace App\Livewire\Public;

use App\Models\Sdg;
use App\Models\Municipality;
use App\Models\DataPoint;
use App\Models\IndicatorStatus;
use Livewire\Component;

class PublicSdgDetail extends Component
{
    public $sdgId;
    public $filterStatus = '';
    public $search = '';

    protected $queryString = ['filterStatus', 'search'];

    public function mount(Sdg $sdg)
    {
        $this->sdgId = $sdg->id;
    }

    public function render()
    {
        $sdg = Sdg::with([
            'indicators' => function ($query) {
                $query->with(['status', 'category'])
                    ->when($this->search, function ($q) {
                        $q->where(function ($subQ) {
                            $subQ->where('code', 'like', '%' . $this->search . '%')
                                ->orWhere('title', 'like', '%' . $this->search . '%');
                        });
                    })
                    ->when($this->filterStatus, function ($q) {
                        $q->where('status_id', $this->filterStatus);
                    });
            }
        ])->findOrFail($this->sdgId);

        $statuses = IndicatorStatus::all();

        // Calculate summary metrics
        $totalIndicators = $sdg->indicators->count();
        $achievedCount = $sdg->indicators->where('status.name', 'Achieved')->count();
        $onTrackCount = $sdg->indicators->where('status.name', 'On Track')->count();
        $atRiskCount = $sdg->indicators->where('status.name', 'At Risk')->count();

        // Get analytics data
        $latestYear = Sdg::latestApprovedYear();
        $trendData = $sdg->getTrendData();
        $municipalityRankings = $sdg->getMunicipalityRankings($latestYear);

        // --- Indicator matrix: municipalities × indicators with latest approved values ---
        $municipalities = Municipality::orderBy('name')->get();
        $allIndicators  = Sdg::find($this->sdgId)?->indicators()->with('category')->orderBy('code')->get() ?? collect();

        // Load latest approved DataPoint per indicator per municipality
        $indicatorIds = $allIndicators->pluck('id');
        $latestDataPoints = DataPoint::approved()
            ->whereIn('indicator_id', $indicatorIds)
            ->get()
            ->groupBy(fn($dp) => $dp->indicator_id . '_' . $dp->municipality_id)
            ->map(fn($dps) => $dps->sortByDesc('year')->first());

        // Build matrix[municipality_id][indicator_id] = DataPoint
        $indicatorMatrix = [];
        foreach ($latestDataPoints as $dp) {
            $indicatorMatrix[$dp->municipality_id][$dp->indicator_id] = $dp;
        }

        return view('livewire.public.public-sdg-detail', [
            'sdg'               => $sdg,
            'statuses'          => $statuses,
            'totalIndicators'   => $totalIndicators,
            'achievedCount'     => $achievedCount,
            'onTrackCount'      => $onTrackCount,
            'atRiskCount'       => $atRiskCount,
            'trendData'         => $trendData,
            'latestYear'        => $latestYear,
            'municipalityRankings' => $municipalityRankings,
            'municipalities'    => $municipalities,
            'allIndicators'     => $allIndicators,
            'indicatorMatrix'   => $indicatorMatrix,
        ]);
    }
}
