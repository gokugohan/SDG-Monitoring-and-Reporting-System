<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationList extends Component
{
    use WithPagination;

    public $search = '';
    public $showDeleteModal = false;
    public $organizationToDelete = null;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($organizationId)
    {
        $this->organizationToDelete = $organizationId;
        $this->showDeleteModal = true;
    }

    public function deleteOrganization()
    {
        if ($this->organizationToDelete) {
            $organization = Organization::find($this->organizationToDelete);
            $organization->delete();

            session()->flash('message', 'Organization deleted successfully.');
            $this->showDeleteModal = false;
            $this->organizationToDelete = null;
        }
    }

    public function render()
    {
        $organizations = Organization::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%');
            })
            ->withCount(['indicators', 'dataPoints'])
            ->paginate(10);

        return view('livewire.admin.organization-list', [
            'organizations' => $organizations,
        ])->layout('layouts.dashboard');
    }
}
