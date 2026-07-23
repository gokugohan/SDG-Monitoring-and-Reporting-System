<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorStatus;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorStatusList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $showDeleteModal = false;
    public $statusToDelete = null;
    public $sortField = 'name';
    public $sortDirection = 'asc';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->statusToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteStatus()
    {
        if ($this->statusToDelete) {
            $status = IndicatorStatus::find($this->statusToDelete);
            $status->delete();

            session()->flash('message', 'Status state removed from registry.');
            $this->showDeleteModal = false;
            $this->statusToDelete = null;
        }
    }

    public function render()
    {
        $statuses = IndicatorStatus::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount('indicators')
            ->orderBy(in_array($this->sortField, ['name', 'indicators_count']) ? $this->sortField : 'name', $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.indicator-status-list', [
            'statuses' => $statuses,
        ])->layout('layouts.dashboard');
    }
}
