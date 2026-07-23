<?php

namespace App\Livewire\Admin;

use App\Models\Municipality;
use Livewire\Component;

class MunicipalityForm extends Component
{
    public $municipalityId;
    public $name;
    public $code;
    public $type = 'Municipality';
    public $area;
    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:10|unique:municipalities,code',
        'type' => 'required|string|max:50',
        'area' => 'nullable|numeric|min:0',
    ];

    public function mount($municipalityId = null)
    {
        if ($municipalityId) {
            $this->municipalityId = $municipalityId;
            $this->isEdit = true;
            $municipality = Municipality::findOrFail($municipalityId);
            $this->name = $municipality->name;
            $this->code = $municipality->code;
            $this->type = $municipality->type;
            $this->area = $municipality->area;

            $this->rules['code'] = 'required|string|max:10|unique:municipalities,code,' . $this->municipalityId;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $municipality = Municipality::findOrFail($this->municipalityId);
            $municipality->update([
                'name' => $this->name,
                'code' => $this->code,
                'type' => $this->type,
                'area' => $this->area,
            ]);
            session()->flash('message', 'Geographical domain updated successfully.');
        } else {
            Municipality::create([
                'name' => $this->name,
                'code' => $this->code,
                'type' => $this->type,
                'area' => $this->area,
            ]);
            session()->flash('message', 'Geographical domain registered successfully.');
        }

        return redirect()->route('console.municipalities.index');
    }

    public function render()
    {
        return view('livewire.admin.municipality-form')->layout('layouts.dashboard');
    }
}
