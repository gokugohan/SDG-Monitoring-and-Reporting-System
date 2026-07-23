<?php

namespace App\Livewire\Admin;

use App\Models\Indicator;
use App\Models\Sdg;
use App\Models\IndicatorCategory;
use App\Models\IndicatorStatus;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterSdg = '';
    public $filterCategory = '';
    public $filterStatus = '';
    public $showDeleteModal = false;
    public $indicatorToDelete = null;
    public $sortField = 'code';
    public $sortDirection = 'asc';

    protected $queryString = ['search', 'filterSdg', 'filterCategory', 'filterStatus'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSdg()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function confirmDelete($indicatorId)
    {
        $this->indicatorToDelete = $indicatorId;
        $this->showDeleteModal = true;
    }

    public function deleteIndicator()
    {
        if ($this->indicatorToDelete) {
            $indicator = Indicator::find($this->indicatorToDelete);
            $indicator->delete();

            session()->flash('message', 'Indicator deleted successfully.');
            $this->showDeleteModal = false;
            $this->indicatorToDelete = null;
        }
    }

    public function render()
    {
        $indicators = Indicator::query()
            ->with(['sdg', 'category', 'status'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('code', 'like', '%' . $this->search . '%')
                        ->orWhere('title', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterSdg, function ($query) {
                $query->where('sdg_id', $this->filterSdg);
            })
            ->when($this->filterCategory, function ($query) {
                $query->where('category_id', $this->filterCategory);
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status_id', $this->filterStatus);
            })
            ->orderBy(in_array($this->sortField, ['code', 'title', 'sdg_id']) ? $this->sortField : 'code', $this->sortDirection)
            ->paginate(15);

        $sdgs = Sdg::orderBy('number')->get();
        $categories = IndicatorCategory::all();
        $statuses = IndicatorStatus::all();

        return view('livewire.admin.indicator-list', [
            'indicators' => $indicators,
            'sdgs' => $sdgs,
            'categories' => $categories,
            'statuses' => $statuses,
        ])->layout('layouts.dashboard');
    }
}
