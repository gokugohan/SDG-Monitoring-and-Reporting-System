<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationShow extends Component
{
    use WithPagination;

    public $organizationId;

    public function mount($organizationId)
    {
        $this->organizationId = $organizationId;
    }

    public function render()
    {
        $organization = Organization::withCount(['indicators', 'dataPoints', 'users'])
            ->findOrFail($this->organizationId);

        $indicators = $organization->indicators()
            ->with('sdg')
            ->orderBy('code')
            ->paginate(10, ['*'], 'indicatorsPage');

        $dataPoints = $organization->dataPoints()
            ->with(['indicator.sdg', 'municipality'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'dataPointsPage');

        $users = $organization->users()->orderBy('name')->get();

        return view('livewire.admin.organization-show', [
            'organization' => $organization,
            'indicators' => $indicators,
            'dataPoints' => $dataPoints,
            'users' => $users,
        ])->layout('layouts.dashboard');
    }
}
