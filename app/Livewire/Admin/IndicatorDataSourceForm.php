<?php

namespace App\Livewire\Admin;

use App\Models\IndicatorDataSource;
use App\Models\Indicator;
use App\Models\Organization;
use Livewire\Component;

class IndicatorDataSourceForm extends Component
{
    public $sourceId;
    public $indicator_id;
    public $organization_id;
    public $preferred_source = false;
    public $notes;
    public $isEdit = false;

    protected $rules = [
        'indicator_id' => 'required|exists:indicators,id',
        'organization_id' => 'required|exists:organizations,id',
        'preferred_source' => 'boolean',
        'notes' => 'nullable|string',
    ];

    public function mount($sourceId = null)
    {
        if ($sourceId) {
            $this->sourceId = $sourceId;
            $this->isEdit = true;
            $source = IndicatorDataSource::findOrFail($sourceId);
            $this->indicator_id = $source->indicator_id;
            $this->organization_id = $source->organization_id;
            $this->preferred_source = $source->preferred_source;
            $this->notes = $source->notes;
        }
    }

    public function save()
    {
        $this->validate();

        // Check for duplicate but only if not editing the same record
        $exists = IndicatorDataSource::where('indicator_id', $this->indicator_id)
            ->where('organization_id', $this->organization_id)
            ->when($this->isEdit, function ($query) {
                $query->where('id', '!=', $this->sourceId);
            })
            ->exists();

        if ($exists) {
            $this->addError('organization_id', 'This indicator is already associated with this organization.');
            return;
        }

        if ($this->isEdit) {
            $source = IndicatorDataSource::findOrFail($this->sourceId);
            $source->update([
                'indicator_id' => $this->indicator_id,
                'organization_id' => $this->organization_id,
                'preferred_source' => $this->preferred_source,
                'notes' => $this->notes,
            ]);
            session()->flash('message', 'Institutional association updated successfully.');
        } else {
            IndicatorDataSource::create([
                'indicator_id' => $this->indicator_id,
                'organization_id' => $this->organization_id,
                'preferred_source' => $this->preferred_source,
                'notes' => $this->notes,
            ]);
            session()->flash('message', 'Institutional data source registered successfully.');
        }

        return redirect()->route('console.indicator-data-sources.index');
    }

    public function render()
    {
        return view('livewire.admin.indicator-data-source-form', [
            'indicators' => Indicator::orderBy('code')->get(),
            'organizations' => Organization::orderBy('name')->get(),
        ])->layout('layouts.dashboard');
    }
}
