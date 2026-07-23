<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\Municipality;
use App\Models\Organization;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class RecentDataList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterSource = ''; // '' = all, 'import' = from CSV import, 'manual' = manually entered
    public $filterOrganization = '';
    public $filterMunicipality = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $showDeleteModal = false;
    public $dataPointToDelete = null;

    protected $queryString = ['search', 'filterSource', 'filterOrganization', 'filterMunicipality'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSource()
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

    public function resetFilters()
    {
        $this->reset(['search', 'filterSource', 'filterOrganization', 'filterMunicipality']);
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
            DataPoint::find($this->dataPointToDelete)?->delete();

            session()->flash('message', 'Data point deleted successfully.');
            $this->showDeleteModal = false;
            $this->dataPointToDelete = null;
        }
    }

    public function render()
    {
        $query = DataPoint::query()
            ->with(['indicator.sdg', 'organization', 'municipality', 'submitter', 'importBatch'])
            ->when($this->search, function ($query) {
                $query->whereHas('indicator', function ($q) {
                    $q->where('code', 'like', "%{$this->search}%")
                        ->orWhere('title', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterSource === 'import', fn ($query) => $query->whereNotNull('import_batch_id'))
            ->when($this->filterSource === 'manual', fn ($query) => $query->whereNull('import_batch_id'))
            ->when($this->filterOrganization, function ($query) {
                $query->where('organization_id', $this->filterOrganization);
            })
            ->when($this->filterMunicipality, function ($query) {
                $query->where('municipality_id', $this->filterMunicipality);
            });

        // Organization / Municipality / Added By are sorted by their related
        // name, which needs a join — direct columns are sorted in place.
        switch ($this->sortField) {
            case 'organization':
                $query->select('data_points.*')
                    ->leftJoin('organizations', 'organizations.id', '=', 'data_points.organization_id')
                    ->orderBy('organizations.name', $this->sortDirection);
                break;
            case 'municipality':
                $query->select('data_points.*')
                    ->leftJoin('municipalities', 'municipalities.id', '=', 'data_points.municipality_id')
                    ->orderBy('municipalities.name', $this->sortDirection);
                break;
            case 'submitter':
                $query->select('data_points.*')
                    ->leftJoin('users', 'users.id', '=', 'data_points.submitted_by')
                    ->orderBy('users.name', $this->sortDirection);
                break;
            case 'import_batch_id':
                $query->orderBy('import_batch_id', $this->sortDirection);
                break;
            case 'year':
            case 'value':
                $query->orderBy($this->sortField, $this->sortDirection);
                break;
            default:
                $query->orderBy('created_at', $this->sortDirection);
        }

        $dataPoints = $query->paginate(20);

        return view('livewire.admin.recent-data-list', [
            'dataPoints' => $dataPoints,
            'organizations' => Organization::orderBy('name')->get(),
            'municipalities' => Municipality::orderBy('name')->get(),
        ])->layout('layouts.dashboard');
    }
}
