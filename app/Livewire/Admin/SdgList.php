<?php

namespace App\Livewire\Admin;

use App\Models\Sdg;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class SdgList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $showDeleteModal = false;
    public $sdgToDelete = null;
    public $sortField = 'number';
    public $sortDirection = 'asc';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($sdgId)
    {
        $this->sdgToDelete = $sdgId;
        $this->showDeleteModal = true;
    }

    public function deleteSdg()
    {
        if ($this->sdgToDelete) {
            $sdg = Sdg::find($this->sdgToDelete);
            $sdg->delete();

            session()->flash('message', 'SDG deleted successfully.');
            $this->showDeleteModal = false;
            $this->sdgToDelete = null;
        }
    }

    public function render()
    {
        $sdgs = Sdg::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('number', 'like', '%' . $this->search . '%');
            })
            ->withCount('indicators')
            ->orderBy(in_array($this->sortField, ['number', 'title', 'indicators_count']) ? $this->sortField : 'number', $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.sdg-list', [
            'sdgs' => $sdgs,
        ])->layout('layouts.dashboard');
    }
}
