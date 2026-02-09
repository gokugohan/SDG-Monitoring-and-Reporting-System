<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorCategory;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorCategoryList extends Component
{
    use WithPagination;

    public $search = '';
    public $showDeleteModal = false;
    public $categoryToDelete = null;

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
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.indicator-category-list', [
            'categories' => $categories,
        ])->layout('layouts.dashboard');
    }
}
