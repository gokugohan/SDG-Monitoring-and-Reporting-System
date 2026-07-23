<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Organization;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $filterRole = '';
    public $showDeleteModal = false;
    public $userToDelete = null;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'filterRole'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function confirmDelete($userId)
    {
        $this->userToDelete = $userId;
        $this->showDeleteModal = true;
    }

    public function deleteUser()
    {
        if ($this->userToDelete) {
            $user = User::find($this->userToDelete);

            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                session()->flash('error', 'You cannot delete your own account.');
                $this->showDeleteModal = false;
                return;
            }

            $user->delete();
            session()->flash('message', 'User deleted successfully.');
            $this->showDeleteModal = false;
            $this->userToDelete = null;
        }
    }

    public function render()
    {
        $users = User::query()
            ->with('organization')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterRole, function ($query) {
                $query->where('role', $this->filterRole);
            })
            ->orderBy(in_array($this->sortField, ['name', 'email', 'role', 'created_at']) ? $this->sortField : 'created_at', $this->sortDirection)
            ->paginate(15);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ])->layout('layouts.dashboard');
    }
}
