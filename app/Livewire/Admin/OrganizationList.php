<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterType = '';
    public $showDeleteModal = false;
    public $organizationToDelete = null;
    public $sortField = 'name';
    public $sortDirection = 'asc';

    protected $queryString = ['search', 'filterType'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function confirmDelete($organizationId)
    {
        $this->organizationToDelete = $organizationId;
        $this->showDeleteModal = true;
    }

    public function deleteOrganization()
    {
        if ($this->organizationToDelete) {
            $organization = Organization::find($this->organizationToDelete);
            $organization->delete();

            session()->flash('message', 'Organization deleted successfully.');
            $this->showDeleteModal = false;
            $this->organizationToDelete = null;
        }
    }

    public function render()
    {
        $organizations = Organization::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterType, function ($query) {
                $query->where('type', $this->filterType);
            })
            ->withCount(['indicators', 'dataPoints'])
            ->orderBy(in_array($this->sortField, ['name', 'type', 'indicators_count', 'data_points_count']) ? $this->sortField : 'name', $this->sortDirection)
            ->paginate(10);

        $types = Organization::query()->distinct()->orderBy('type')->pluck('type');

        return view('livewire.admin.organization-list', [
            'organizations' => $organizations,
            'types' => $types,
        ])->layout('layouts.dashboard');
    }
}
