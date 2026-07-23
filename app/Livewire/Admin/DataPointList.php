<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\Organization;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class DataPointList extends Component
{
    use WithPagination, HasSortableColumns;

    public $indicatorId;
    public $filterYear = '';
    public $filterOrganization = '';
    public $filterMunicipality = '';
    public $showDeleteModal = false;
    public $dataPointToDelete = null;
    public $sortField = 'year';
    public $sortDirection = 'desc';

    protected $queryString = ['filterYear', 'filterOrganization', 'filterMunicipality'];

    public function mount($indicatorId)
    {
        $this->indicatorId = $indicatorId;
    }

    public function updatingFilterYear()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
    }

    public function updatingFilterMunicipality()
    {
        $this->resetPage();
    }

    public function confirmDelete($dataPointId)
    {
        $this->dataPointToDelete = $dataPointId;
        $this->showDeleteModal = true;
    }

    public function deleteDataPoint()
    {
        if ($this->dataPointToDelete) {
            $dataPoint = DataPoint::find($this->dataPointToDelete);
            $dataPoint->delete();

            session()->flash('message', 'Data point deleted successfully.');
            $this->showDeleteModal = false;
            $this->dataPointToDelete = null;
        }
    }

    protected function sortColumn(): string
    {
        return in_array($this->sortField, ['year', 'value']) ? $this->sortField : 'year';
    }

    public function render()
    {
        $indicator = Indicator::with('sdg')->findOrFail($this->indicatorId);

        $dataPoints = DataPoint::query()
            ->where('indicator_id', $this->indicatorId)
            ->with(['organization', 'municipality'])
            ->when($this->filterYear, function ($query) {
                $query->where('year', $this->filterYear);
            })
            ->when($this->filterOrganization, function ($query) {
                $query->where('organization_id', $this->filterOrganization);
            })
            ->when($this->filterMunicipality, function ($query) {
                $query->where('municipality_id', $this->filterMunicipality);
            })
            ->orderBy($this->sortColumn(), $this->sortDirection)
            ->paginate(15);

        $years = DataPoint::where('indicator_id', $this->indicatorId)
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $organizations = Organization::all();
        $municipalities = \App\Models\Municipality::orderBy('name')->get();

        return view('livewire.admin.data-point-list', [
            'indicator' => $indicator,
            'dataPoints' => $dataPoints,
            'years' => $years,
            'organizations' => $organizations,
            'municipalities' => $municipalities,
        ])->layout('layouts.dashboard');
    }
}
