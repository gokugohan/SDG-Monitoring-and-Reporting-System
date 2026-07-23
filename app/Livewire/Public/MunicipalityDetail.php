<?php

namespace App\Livewire\Public;

use App\Models\Municipality;
use App\Models\Sdg;
use App\Models\Indicator;
use App\Models\IndicatorStatus;
use Livewire\Component;
use Livewire\WithPagination;

class MunicipalityDetail extends Component
{
    use WithPagination;

    public $municipalityId;
    public $search = '';
    public $filterSdg = '';
    public $filterStatus = '';

    protected $queryString = ['search', 'filterSdg', 'filterStatus'];

    public function mount($municipalityId)
    {
        $this->municipalityId = $municipalityId;
    }

    public function render()
    {
        $municipality = Municipality::findOrFail($this->municipalityId);

        // Fetch all SDGs with performance data for this municipality
        $latestYear = Sdg::latestApprovedYear();
        $sdgs = Sdg::all()->map(function ($sdg) use ($municipality, $latestYear) {
            $score = $this->getMunicipalityScoreForSdg($sdg, $municipality->id, $latestYear);
            return [
                'id' => $sdg->id,
                'slug' => $sdg->slug,
                'number' => $sdg->number,
                'title' => $sdg->title,
                'score' => $score,
                'performance_label' => $this->getPerformanceLabelForScore($score),
                'performance_color' => $this->getPerformanceColorForScore($score),
                'performance_bg_class' => $this->getPerformanceBgClassForScore($score),
            ];
        });

        // Calculate overall composite score
        $overallScore = $sdgs->avg('score');

        // Fetch indicators with data points for this municipality
        $indicators = Indicator::with([
            'sdg',
            'status',
            'category',
            'dataPoints' => function ($query) {
                $query->where('municipality_id', $this->municipalityId)->orderBy('year', 'desc');
            }
        ])
            ->whereHas('dataPoints', function ($query) {
                $query->where('municipality_id', $this->municipalityId);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterSdg, function ($query) {
                $query->where('sdg_id', $this->filterSdg);
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status_id', $this->filterStatus);
            })
            ->get()
            ->map(function (Indicator $indicator) {
                $latestDataPoint = $indicator->dataPoints->first();

                $indicator->latest_value = $latestDataPoint ? $latestDataPoint->value : null;
                $indicator->latest_year = $latestDataPoint ? $latestDataPoint->year : null;
                $indicator->performance_score = ($indicator->latest_value && $indicator->target_value)
                    ? ($indicator->latest_value / $indicator->target_value) * 100
                    : 0;

                return $indicator;
            });

        return view('livewire.public.public-municipality-detail', [
            'municipality' => $municipality,
            'sdgs' => $sdgs,
            'overallScore' => $overallScore,
            'indicators' => $indicators,
            'allSdgs' => Sdg::all(),
            'statuses' => IndicatorStatus::all(),
        ]);
    }

    private function getMunicipalityScoreForSdg($sdg, $municipalityId, $year)
    {
        $indicators = $sdg->indicators()->with([
            'dataPoints' => function ($q) use ($municipalityId, $year) {
                $q->approved()->where('municipality_id', $municipalityId)->where('year', $year);
            }
        ])->get();

        if ($indicators->isEmpty()) {
            return 0.0;
        }

        $scores = $indicators->map(function ($indicator) {
            $dataPoint = $indicator->dataPoints->first();
            if (!$dataPoint || !$indicator->target_value || $indicator->target_value == 0) {
                return null;
            }
            return ($dataPoint->value / $indicator->target_value) * 100;
        })->filter(fn($s) => $s !== null);

        if ($scores->isEmpty()) {
            return 0.0;
        }

        return round($scores->average(), 2);
    }

    private function getPerformanceLabelForScore($score)
    {
        if ($score >= 85)
            return __('SDG Achieved');
        if ($score >= 65)
            return __('Challenges Remain');
        if ($score >= 50)
            return __('Significant Challenges');
        return __('Major Challenges');
    }

    private function getPerformanceColorForScore($score)
    {
        if ($score >= 85)
            return '#28a745'; // Green
        if ($score >= 65)
            return '#ffc107'; // Yellow
        if ($score >= 50)
            return '#fd7e14'; // Orange
        return '#dc3545';     // Red
    }

    private function getPerformanceBgClassForScore($score)
    {
        if ($score >= 85)
            return 'bg-sdg-achieved';
        if ($score >= 65)
            return 'bg-sdg-challenges';
        if ($score >= 50)
            return 'bg-sdg-significant';
        return 'bg-sdg-major';
    }
}
