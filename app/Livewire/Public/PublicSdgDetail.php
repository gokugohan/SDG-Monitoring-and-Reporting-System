<?php

namespace App\Livewire\Public;

use App\Models\Sdg;
use App\Models\IndicatorStatus;
use Livewire\Component;

class PublicSdgDetail extends Component
{
    public $sdgId;
    public $filterStatus = '';
    public $search = '';

    protected $queryString = ['filterStatus', 'search'];

    public function mount($sdgId)
    {
        $this->sdgId = $sdgId;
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
        $trendData = $sdg->getTrendData();
        $municipalityRankings = $sdg->getMunicipalityRankings(2024);

        return view('livewire.public.public-sdg-detail', [
            'sdg' => $sdg,
            'statuses' => $statuses,
            'totalIndicators' => $totalIndicators,
            'achievedCount' => $achievedCount,
            'onTrackCount' => $onTrackCount,
            'atRiskCount' => $atRiskCount,
            'trendData' => $trendData,
            'municipalityRankings' => $municipalityRankings,
        ]);
    }
}
