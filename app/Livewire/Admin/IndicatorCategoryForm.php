<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorCategory;
use Livewire\Component;

class IndicatorCategoryForm extends Component
{
    public $categoryId;
    public $name;
    public $description;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255|unique:indicator_categories,name',
        'description' => 'nullable|string',
    ];

    public function mount($categoryId = null)
    {
        if ($categoryId) {
            $this->categoryId = $categoryId;
            $this->isEdit = true;
            $category = IndicatorCategory::findOrFail($categoryId);
            $this->name = $category->name;
            $this->description = $category->description;

            $this->rules['name'] = 'required|string|max:255|unique:indicator_categories,name,' . $this->categoryId;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $category = IndicatorCategory::findOrFail($this->categoryId);
            $category->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Category updated successfully.');
        } else {
            IndicatorCategory::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Category created successfully.');
        }

        return redirect()->route('console.indicator-categories.index');
    }

    public function render()
    {
        return view('livewire.admin.indicator-category-form')->layout('layouts.dashboard');
    }
}
