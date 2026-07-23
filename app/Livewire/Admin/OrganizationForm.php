<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use Livewire\Component;

class OrganizationForm extends Component
{
    public $organizationId;
    public $name;
    public $type;
    public $contact_info;
    public $email;
    public $phone;
    public $website;

    public $isEdit = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'contact_info' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
        ];
    }

    public function mount($organizationId = null)
    {
        if ($organizationId) {
            $this->isEdit = true;
            $this->organizationId = $organizationId;
            $this->loadOrganization();
        }
    }

    public function loadOrganization()
    {
        $organization = Organization::findOrFail($this->organizationId);
        $this->name = $organization->name;
        $this->type = $organization->type;
        $this->contact_info = $organization->contact_info;
        $this->email = $organization->email;
        $this->phone = $organization->phone;
        $this->website = $organization->website;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'type' => $this->type,
            'contact_info' => $this->contact_info,
            'email' => $this->email,
            'phone' => $this->phone,
            'website' => $this->website,
        ];

        if ($this->isEdit) {
            $organization = Organization::findOrFail($this->organizationId);
            $organization->update($data);
            session()->flash('message', 'Organization updated successfully.');
        } else {
            Organization::create($data);
            session()->flash('message', 'Organization created successfully.');
        }

        return redirect()->route('console.organizations.index');
    }

    public function render()
    {
        return view('livewire.admin.organization-form')->layout('layouts.dashboard');
    }
}
