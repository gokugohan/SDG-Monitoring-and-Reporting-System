<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorCategory;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorCategoryList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $showDeleteModal = false;
    public $categoryToDelete = null;
    public $sortField = 'name';
    public $sortDirection = 'asc';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->categoryToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteCategory()
    {
        if ($this->categoryToDelete) {
            $category = IndicatorCategory::find($this->categoryToDelete);
            $category->delete();

            session()->flash('message', 'Category deleted from registry successfully.');
            $this->showDeleteModal = false;
            $this->categoryToDelete = null;
        }
    }

    public function render()
    {
        $categories = IndicatorCategory::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount('indicators')
            ->orderBy(in_array($this->sortField, ['name', 'indicators_count']) ? $this->sortField : 'name', $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.indicator-category-list', [
            'categories' => $categories,
        ])->layout('layouts.dashboard');
    }
}
