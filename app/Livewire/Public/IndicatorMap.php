<?php

namespace App\Livewire\Public;

use App\Models\Indicator;
use App\Models\Municipality;
use Livewire\Component;

class IndicatorMap extends Component
{
    public $indicatorId;
    public $year;

    public function mount($indicator = null)
    {
        $this->indicatorId = $indicator ?? Indicator::first()?->id;
        $this->year = Indicator::find($this->indicatorId)?->latestYear ?? date('Y');
    }

    public function render()
    {
        $indicator = Indicator::with([
            'sdg',
            'dataPoints' => function ($q) {
                $q->where('year', $this->year)->with(['municipality', 'indicator']);
            }
        ])->findOrFail($this->indicatorId);

        $municipalities = Municipality::select("id", "name", "code")->get();

        // Map values to municipalities
        $mapData = $municipalities->map(function ($m) use ($indicator) {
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

        $this->dispatch('map-updated', mapData: $mapData);

        return view('livewire.public.indicator-map', [
            'indicator' => $indicator,
            'mapData' => $mapData,
            'indicators' => Indicator::all(),
            'availableYears' => $indicator->dataPoints()->distinct()->pluck('year')->sortDesc(),
        ])->layout('layouts.app');
    }
}
