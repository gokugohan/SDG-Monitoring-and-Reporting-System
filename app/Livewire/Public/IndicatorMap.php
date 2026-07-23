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

    public function mount(?Indicator $indicator = null)
    {
        $this->indicatorId = $indicator?->id ?? Indicator::first()?->id;
        $this->year = Indicator::find($this->indicatorId)?->latestYear ?? date('Y');
    }

    /**
     * Switching indicators can leave $year pointing at a year the new
     * indicator has no data for at all (e.g. was on 2025, new indicator's
     * data stops at 2022) — snap back to that indicator's own latest year.
     */
    public function updatedIndicatorId()
    {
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

        // The slider's Alpine state is initialized once from a @push('scripts') block,
        // which only renders on the very first page load — it never sees the fresh
        // $allYears/$year computed above when the indicator (and therefore the
        // available years) changes. Push the current values as a browser event so
        // the slider can resync itself on every render, not just the first one.
        $this->dispatch('years-updated', years: $allYears->all(), year: (int) $this->year);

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
