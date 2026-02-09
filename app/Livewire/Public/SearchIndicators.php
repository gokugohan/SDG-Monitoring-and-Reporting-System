<?php

namespace App\Livewire\Public;

use App\Models\Indicator;
use App\Models\Sdg;
use App\Models\IndicatorStatus;
use Livewire\Component;
use Livewire\WithPagination;

class SearchIndicators extends Component
{
    use WithPagination;

    public $search = '';
    public $filterSdg = '';
    public $filterStatus = '';
    public $filterCategory = '';
    public $filterOrg = '';
    public $sortOrder = 'asc';
    public $viewMode = 'grid';

    protected $queryString = [
        'search',
        'filterSdg',
        'filterStatus',
        'filterCategory',
        'filterOrg',
        'sortOrder',
        'viewMode'
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSdg()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingFilterOrg()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterSdg', 'filterStatus', 'filterCategory', 'filterOrg', 'sortOrder']);
    }

    public function render()
    {
        $indicators = Indicator::query()
            ->with(['sdg', 'status', 'category'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('code', 'like', '%' . $this->search . '%')
                        ->orWhere('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterSdg, function ($query) {
                $query->where('sdg_id', $this->filterSdg);
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status_id', $this->filterStatus);
            })
            ->when($this->filterCategory, function ($query) {
                $query->where('indicator_category_id', $this->filterCategory);
            })
            ->when($this->filterOrg, function ($query) {
                $query->whereHas('organizations', function ($q) {
                    $q->where('organizations.id', $this->filterOrg);
                });
            })
            ->when($this->sortOrder, function ($query) {
                if ($this->sortOrder === 'latest') {
                    $query->latest();
                } elseif ($this->sortOrder === 'desc') {
                    $query->orderBy('code', 'desc');
                } else {
                    $query->orderBy('code', 'asc');
                }
            })
            ->paginate(20);

        return view('livewire.public.search-indicators', [
            'indicators' => $indicators,
            'sdgs' => \App\Models\Sdg::orderBy('number')->get(),
            'statuses' => \App\Models\IndicatorStatus::all(),
            'categories' => \App\Models\IndicatorCategory::all(),
            'organizations' => \App\Models\Organization::orderBy('name')->get(),
        ]);
    }
}
