<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Organization;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class UserForm extends Component
{
    public $userId;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role = 'viewer';
    public $organization_id;

    public $isEdit = false;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'role' => 'required|in:admin,contributor,viewer',
            'organization_id' => 'nullable|exists:organizations,id',
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } elseif ($this->password) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        return $rules;
    }

    public function mount($userId = null)
    {
        if ($userId) {
            $this->isEdit = true;
            $this->userId = $userId;
            $this->loadUser();
        }
    }

    public function loadUser()
    {
        $user = User::findOrFail($this->userId);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->organization_id = $user->organization_id;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'organization_id' => $this->organization_id,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->isEdit) {
            $user = User::findOrFail($this->userId);
            $user->update($data);
            session()->flash('message', 'User updated successfully.');
        } else {
            User::create($data);
            session()->flash('message', 'User created successfully.');
        }

        return redirect()->route('console.users.index');
    }

    public function render()
    {
        $organizations = Organization::all();

        return view('livewire.admin.user-form', [
            'organizations' => $organizations,
        ])->layout('layouts.dashboard');
    }
}
