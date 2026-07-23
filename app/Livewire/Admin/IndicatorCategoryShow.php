<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\IndicatorCategory;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorCategoryShow extends Component
{
    use WithPagination;

    public $categoryId;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    public function render()
    {
        $category = IndicatorCategory::withCount('indicators')->findOrFail($this->categoryId);

        $indicators = $category->indicators()
            ->with(['sdg', 'status'])
            ->orderBy('code')
            ->paginate(15);

        $dataPointsCount = DataPoint::whereHas('indicator', function ($q) {
            $q->where('category_id', $this->categoryId);
        })->count();

        return view('livewire.admin.indicator-category-show', [
            'category' => $category,
            'indicators' => $indicators,
            'dataPointsCount' => $dataPointsCount,
        ])->layout('layouts.dashboard');
    }
}
