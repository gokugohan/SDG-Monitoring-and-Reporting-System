<?php

namespace App\Livewire\Admin;

use App\Models\ImportBatch;
use App\Models\User;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class ImportHistoryList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterUser = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'filterUser'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterUser()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterUser']);
        $this->resetPage();
    }

    protected function sortColumn(): string
    {
        return in_array($this->sortField, ['created_at', 'imported_count', 'error_count'])
            ? $this->sortField
            : 'created_at';
    }

    public function render()
    {
        $batches = ImportBatch::with('user')
            ->withCount([
                'dataPoints',
                'dataPoints as pending_count' => fn($q) => $q->where('approval_status', 'submitted'),
            ])
            ->when($this->search, function ($query) {
                $query->where('filename', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterUser, function ($query) {
                $query->where('user_id', $this->filterUser);
            })
            ->orderBy($this->sortColumn(), $this->sortDirection)
            ->paginate(15);

        $users = User::whereIn('id', ImportBatch::query()->distinct()->pluck('user_id'))
            ->orderBy('name')
            ->get();

        return view('livewire.admin.import-history-list', [
            'batches' => $batches,
            'users' => $users,
        ])->layout('layouts.dashboard');
    }
}
