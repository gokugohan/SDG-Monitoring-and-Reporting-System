<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\Organization;
use Livewire\Component;

class DataPointForm extends Component
{
    public $dataPointId;
    public $indicator_id;
    public $organization_id;
    public $year;
    public $value;
    public $unit;
    public $notes;
    public $source_document;
    public $municipality_id;

    public $isEdit = false;
    public $indicator;

    protected function rules()
    {
        $uniqueRule = 'unique:data_points,year,' . $this->dataPointId . ',id,indicator_id,' . $this->indicator_id . ',organization_id,' . $this->organization_id . ',municipality_id,' . ($this->municipality_id ?: 'NULL');

        return [
            'indicator_id' => 'required|exists:indicators,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'municipality_id' => 'nullable|exists:municipalities,id',
            'year' => 'required|integer|min:1990|max:2050|' . $uniqueRule,
            'value' => 'required|numeric',
            'unit' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'source_document' => 'nullable|string|max:255',
        ];
    }

    public function mount($indicatorId, $dataPointId = null)
    {
        $this->indicator_id = $indicatorId;
        $this->indicator = Indicator::with('sdg')->findOrFail($indicatorId);
        $this->unit = $this->indicator->unit;

        if ($dataPointId) {
            $this->isEdit = true;
            $this->dataPointId = $dataPointId;
            $this->loadDataPoint();
        }
    }

    public function loadDataPoint()
    {
        $dataPoint = DataPoint::findOrFail($this->dataPointId);
        $this->organization_id = $dataPoint->organization_id;
        $this->municipality_id = $dataPoint->municipality_id;
        $this->year = $dataPoint->year;
        $this->value = $dataPoint->value;
        $this->unit = $dataPoint->unit ?? $this->indicator->unit;
        $this->notes = $dataPoint->notes;
        $this->source_document = $dataPoint->source_document;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'indicator_id' => $this->indicator_id,
            'organization_id' => $this->organization_id,
            'municipality_id' => $this->municipality_id,
            'year' => $this->year,
            'value' => $this->value,
            'unit' => $this->unit,
            'notes' => $this->notes,
            'source_document' => $this->source_document,
        ];

        if ($this->isEdit) {
            $dataPoint = DataPoint::findOrFail($this->dataPointId);
            $dataPoint->update($data);
            session()->flash('message', 'Data point updated successfully.');
        } else {
            $data['approval_status'] = 'approved';
            $data['submitted_by'] = auth()->id();
            $data['submitted_at'] = now();
            $data['reviewed_by'] = auth()->id();
            $data['reviewed_at'] = now();
            DataPoint::create($data);
            session()->flash('message', 'Data point created successfully.');
        }

        return redirect()->route('admin.indicators.data-points', $this->indicator_id);
    }

    public function render()
    {
        $organizations = Organization::all();
        $municipalities = \App\Models\Municipality::orderBy('name')->get();

        return view('livewire.admin.data-point-form', [
            'organizations' => $organizations,
            'municipalities' => $municipalities,
        ])->layout('layouts.dashboard');
    }
}
