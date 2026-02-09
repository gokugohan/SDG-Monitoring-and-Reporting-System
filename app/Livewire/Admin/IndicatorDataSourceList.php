<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorDataSource;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorDataSourceList extends Component
{
    use WithPagination;

    public $search = '';
    public $showDeleteModal = false;
    public $sourceToDelete = null;

    protected $queryString = ['search'];

    public function updatingSearch()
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
            ->whereHas('indicator', function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('organization', function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.indicator-data-source-list', [
            'sources' => $sources,
        ])->layout('layouts.dashboard');
    }
}
