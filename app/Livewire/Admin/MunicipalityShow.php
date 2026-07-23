<?php

namespace App\Livewire\Admin;

use App\Models\Municipality;
use Livewire\Component;
use Livewire\WithPagination;

class MunicipalityShow extends Component
{
    use WithPagination;

    public $municipalityId;

    public function mount($municipalityId)
    {
        $this->municipalityId = $municipalityId;
    }

    public function render()
    {
        $municipality = Municipality::withCount('dataPoints')->findOrFail($this->municipalityId);

        $dataPoints = $municipality->dataPoints()
            ->with(['indicator.sdg', 'organization'])
            ->orderByDesc('created_at')
            ->paginate(15);

        $indicatorsCovered = $municipality->dataPoints()->distinct('indicator_id')->count('indicator_id');
        $latestYear = $municipality->dataPoints()->max('year');

        return view('livewire.admin.municipality-show', [
            'municipality' => $municipality,
            'dataPoints' => $dataPoints,
            'indicatorsCovered' => $indicatorsCovered,
            'latestYear' => $latestYear,
        ])->layout('layouts.dashboard');
    }
}
