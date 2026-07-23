<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorStatus;
use Livewire\Component;

class IndicatorStatusForm extends Component
{
    public $statusId;
    public $name;
    public $color_code = '#6366f1'; // Default indigo
    public $description;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255|unique:indicator_statuses,name',
        'color_code' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
        'description' => 'nullable|string',
    ];

    public function mount($statusId = null)
    {
        if ($statusId) {
            $this->statusId = $statusId;
            $this->isEdit = true;
            $status = IndicatorStatus::findOrFail($statusId);
            $this->name = $status->name;
            $this->color_code = $status->color_code;
            $this->description = $status->description;

            $this->rules['name'] = 'required|string|max:255|unique:indicator_statuses,name,' . $this->statusId;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $status = IndicatorStatus::findOrFail($this->statusId);
            $status->update([
                'name' => $this->name,
                'color_code' => $this->color_code,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Lifecycle status updated successfully.');
        } else {
            IndicatorStatus::create([
                'name' => $this->name,
                'color_code' => $this->color_code,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Lifecycle status established in registry.');
        }

        return redirect()->route('console.indicator-statuses.index');
    }

    public function render()
    {
        return view('livewire.admin.indicator-status-form')->layout('layouts.dashboard');
    }
}
