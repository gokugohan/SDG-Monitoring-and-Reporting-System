<?php

namespace App\Livewire\Public;

use App\Models\Indicator;
use App\Models\Municipality;
use Livewire\Component;

class IndicatorMap extends Component
{
    public $indicatorId;
    public $year;
    public $secondIndicatorId = null;
    public $comparisonMode = false;

    public function mount($indicator = null)
    {
        $this->indicatorId = $indicator ?? Indicator::first()?->id;
        $this->year = Indicator::find($this->indicatorId)?->latestYear ?? date('Y');
    }

    public function toggleComparison()
    {
        $this->comparisonMode = !$this->comparisonMode;
        if ($this->comparisonMode && !$this->secondIndicatorId) {
            $this->secondIndicatorId = Indicator::where('id', '!=', $this->indicatorId)->first()?->id;
        }
    }

    public function getMapDataForIndicator($indicatorId, $year)
    {
        $indicator = Indicator::with([
            'dataPoints' => function ($q) use ($year) {
                $q->approved()->where('year', $year)->with(['municipality', 'indicator']);
            }
        ])->find($indicatorId);

        if (!$indicator) return collect();

        $municipalities = Municipality::select("id", "name", "code")->get();

        return $municipalities->map(function ($m) use ($indicator) {
            $dp = $indicator->dataPoints->where('municipality_id', $m->id)->first();
            return [
                'id' => $m->id,
                'name' => $m->name,
                'code' => $m->code,
                'value' => $dp?->value,
                'formatted' => $dp?->formatted_value ?? __('No data'),
                'color' => $dp?->performance_color ?? '#E5E7EB',
            ];
        });
    }

    public function render()
    {
        $indicator = Indicator::with(['sdg'])->findOrFail($this->indicatorId);

        $mapData = $this->getMapDataForIndicator($this->indicatorId, $this->year);

        $this->dispatch('map-updated', mapData: $mapData);

        // Get all available years across all data points for the slider
        $allYears = $indicator->dataPoints()->approved()->distinct()->pluck('year')->sort()->values();

        $comparisonMapData = null;
        $secondIndicator = null;
        if ($this->comparisonMode && $this->secondIndicatorId) {
            $secondIndicator = Indicator::with('sdg')->find($this->secondIndicatorId);
            $comparisonMapData = $this->getMapDataForIndicator($this->secondIndicatorId, $this->year);
            $this->dispatch('comparison-map-updated', mapData: $comparisonMapData);
        }

        return view('livewire.public.indicator-map', [
            'indicator' => $indicator,
            'mapData' => $mapData,
            'indicators' => Indicator::all(),
            'availableYears' => $allYears->sortDesc(),
            'allYearsSorted' => $allYears,
            'comparisonMapData' => $comparisonMapData,
            'secondIndicator' => $secondIndicator,
        ])->layout('layouts.app');
    }
}
