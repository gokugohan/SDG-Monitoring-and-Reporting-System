<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorDataSource;
use App\Models\Organization;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorDataSourceList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterOrganization = '';
    public $showDeleteModal = false;
    public $sourceToDelete = null;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'filterOrganization'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->sourceToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteSource()
    {
        if ($this->sourceToDelete) {
            $source = IndicatorDataSource::find($this->sourceToDelete);
            $source->delete();

            session()->flash('message', 'Institutional data association removed from registry.');
            $this->showDeleteModal = false;
            $this->sourceToDelete = null;
        }
    }

    public function render()
    {
        $sources = IndicatorDataSource::query()
            ->with(['indicator', 'organization'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('indicator', function ($q2) {
                        $q2->where('title', 'like', "%{$this->search}%")
                            ->orWhere('code', 'like', "%{$this->search}%");
                    })->orWhereHas('organization', function ($q2) {
                        $q2->where('name', 'like', "%{$this->search}%");
                    });
                });
            })
            ->when($this->filterOrganization, function ($query) {
                $query->where('organization_id', $this->filterOrganization);
            })
            ->orderBy(in_array($this->sortField, ['created_at', 'preferred_source']) ? $this->sortField : 'created_at', $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.indicator-data-source-list', [
            'sources' => $sources,
            'organizations' => Organization::orderBy('name')->get(),
        ])->layout('layouts.dashboard');
    }
}
