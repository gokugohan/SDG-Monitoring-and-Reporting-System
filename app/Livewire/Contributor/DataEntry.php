<?php

namespace App\Livewire\Contributor;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\User;
use App\Notifications\DataSubmittedNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class DataEntry extends Component
{
    public $indicator_id;
    public $year;
    public $value;
    public $notes;
    public $source_document;
    public $municipality_id;

    public $selectedIndicator = null;

    protected function rules()
    {
        $user = auth()->user();
        $uniqueRule = 'unique:data_points,year,NULL,id,indicator_id,' . $this->indicator_id . ',organization_id,' . $user->organization_id . ',municipality_id,' . ($this->municipality_id ?: 'NULL');

        return [
            'indicator_id' => 'required|exists:indicators,id',
            'municipality_id' => 'nullable|exists:municipalities,id',
            'year' => 'required|integer|min:1990|max:2050|' . $uniqueRule,
            'value' => 'required|numeric',
            'notes' => 'nullable|string',
            'source_document' => 'nullable|string|max:255',
        ];
    }

    public function updatedIndicatorId()
    {
        if ($this->indicator_id) {
            $this->selectedIndicator = Indicator::with('sdg')->find($this->indicator_id);
        }
    }

    public function save()
    {
        $this->validate();

        $user = auth()->user();

        DataPoint::create([
            'indicator_id' => $this->indicator_id,
            'organization_id' => $user->organization_id,
            'municipality_id' => $this->municipality_id,
            'year' => $this->year,
            'value' => $this->value,
            'unit' => $this->selectedIndicator->unit,
            'notes' => $this->notes,
            'source_document' => $this->source_document,
            'approval_status' => 'submitted',
            'submitted_by' => $user->id,
            'submitted_at' => now(),
        ]);

        // Notify admins
        $dataPoint = DataPoint::with(['indicator', 'organization', 'submitter'])->find(DataPoint::max('id'));
        if ($dataPoint) {
            $admins = User::where('role', 'admin')->get();
            Notification::send($admins, new DataSubmittedNotification($dataPoint));
        }

        session()->flash('message', 'Data point submitted for review.');

        // Reset form
        $this->reset(['year', 'value', 'notes', 'source_document', 'municipality_id']);
    }

    public function render()
    {
        $user = auth()->user();

        // Get indicators assigned to contributor's organization
        $indicators = Indicator::with('sdg')
            ->whereHas('organizations', function ($query) use ($user) {
                $query->where('organization_id', $user->organization_id);
            })
            ->orderBy('code')
            ->get();

        return view('livewire.contributor.data-entry', [
            'indicators' => $indicators,
            'municipalities' => \App\Models\Municipality::orderBy('name')->get(),
        ])->layout('layouts.dashboard');
    }
}
