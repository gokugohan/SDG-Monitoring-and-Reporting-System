<?php

namespace App\Livewire\Admin;

use App\Models\Municipality;
use App\Livewire\Concerns\HasSortableColumns;
use Livewire\Component;
use Livewire\WithPagination;

class MunicipalityList extends Component
{
    use WithPagination, HasSortableColumns;

    public $search = '';
    public $showDeleteModal = false;
    public $municipalityToDelete = null;
    public $sortField = 'name';
    public $sortDirection = 'asc';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->municipalityToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteMunicipality()
    {
        if ($this->municipalityToDelete) {
            $municipality = Municipality::find($this->municipalityToDelete);
            $municipality->delete();

            session()->flash('message', 'Geographical domain removed from registry.');
            $this->showDeleteModal = false;
            $this->municipalityToDelete = null;
        }
    }

    public function render()
    {
        $municipalities = Municipality::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->withCount('dataPoints')
            ->orderBy(in_array($this->sortField, ['name', 'code', 'type', 'area', 'data_points_count']) ? $this->sortField : 'name', $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.municipality-list', [
            'municipalities' => $municipalities,
        ])->layout('layouts.dashboard');
    }
}
