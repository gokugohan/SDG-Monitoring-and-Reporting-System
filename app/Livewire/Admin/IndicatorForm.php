<?php

namespace App\Livewire\Admin;

use App\Models\Indicator;
use App\Models\Sdg;
use App\Models\IndicatorCategory;
use App\Models\IndicatorStatus;
use App\Models\Organization;
use Livewire\Component;

class IndicatorForm extends Component
{
    public $indicatorId;
    public $sdg_id;
    public $code;
    public $title;
    public $description;
    public $unit;
    public $category_id;
    public $status_id;
    public $target_value;
    public $target_year;
    public $status_override = false;
    public $calculated_status_name = '';
    public $selectedOrganizations = [];

    public $isEdit = false;

    protected function rules()
    {
        return [
            'sdg_id' => 'required|exists:sdgs,id',
            'code' => 'required|string|max:255|unique:indicators,code,' . $this->indicatorId,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:indicator_categories,id',
            'status_id' => 'nullable|exists:indicator_statuses,id',
            'target_value' => 'nullable|numeric',
            'target_year' => 'nullable|integer|min:2020|max:2050',
            'selectedOrganizations' => 'array',
        ];
    }

    public function mount($indicatorId = null)
    {
        if ($indicatorId) {
            $this->isEdit = true;
            $this->indicatorId = $indicatorId;
            $this->loadIndicator();
        }
    }

    public function loadIndicator()
    {
        $indicator = Indicator::with('organizations')->findOrFail($this->indicatorId);
        $this->sdg_id = $indicator->sdg_id;
        $this->code = $indicator->code;
        $this->title = $indicator->title;
        $this->description = $indicator->description;
        $this->unit = $indicator->unit;
        $this->category_id = $indicator->category_id;
        $this->status_id = $indicator->status_id;
        $this->target_value = $indicator->target_value;
        $this->target_year = $indicator->target_year;
        $this->status_override = (bool) $indicator->status_override;
        $this->calculated_status_name = $indicator->calculatedStatus?->name ?? 'Not calculated';
        $this->selectedOrganizations = $indicator->organizations->pluck('id')->toArray();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'sdg_id' => $this->sdg_id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'unit' => $this->unit,
            'category_id' => $this->category_id,
            'status_id' => $this->status_override ? $this->status_id : null,
            'status_override' => $this->status_override,
            'target_value' => $this->target_value,
            'target_year' => $this->target_year,
        ];

        if ($this->isEdit) {
            $indicator = Indicator::findOrFail($this->indicatorId);
            $indicator->update($data);
            session()->flash('message', 'Indicator updated successfully.');
        } else {
            $indicator = Indicator::create($data);
            session()->flash('message', 'Indicator created successfully.');
        }

        // Sync organizations
        $indicator->organizations()->sync($this->selectedOrganizations);

        return redirect()->route('console.indicators.index');
    }

    public function render()
    {
        $sdgs = Sdg::orderBy('number')->get();
        $categories = IndicatorCategory::all();
        $statuses = IndicatorStatus::all();
        $organizations = Organization::all();

        return view('livewire.admin.indicator-form', [
            'sdgs' => $sdgs,
            'categories' => $categories,
            'statuses' => $statuses,
            'organizations' => $organizations,
        ])->layout('layouts.dashboard');
    }
}
