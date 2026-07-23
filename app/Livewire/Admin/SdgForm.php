<?php

namespace App\Livewire\Admin;

use App\Models\Sdg;
use Livewire\Component;

class SdgForm extends Component
{
    public $sdgId;
    public $number;
    public $title;
    public $description;
    public $color_code;
    public $icon_url;

    public $isEdit = false;

    protected function rules()
    {
        return [
            'number' => 'required|integer|min:1|max:17|unique:sdgs,number,' . $this->sdgId,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color_code' => 'nullable|string|max:7',
            'icon_url' => 'nullable|url',
        ];
    }

    public function mount($sdgId = null)
    {
        if ($sdgId) {
            $this->isEdit = true;
            $this->sdgId = $sdgId;
            $this->loadSdg();
        }
    }

    public function loadSdg()
    {
        $sdg = Sdg::findOrFail($this->sdgId);
        $this->number = $sdg->number;
        $this->title = $sdg->title;
        $this->description = $sdg->description;
        $this->color_code = $sdg->color_code;
        $this->icon_url = $sdg->icon_url;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $sdg = Sdg::findOrFail($this->sdgId);
            $sdg->update([
                'number' => $this->number,
                'title' => $this->title,
                'description' => $this->description,
                'color_code' => $this->color_code,
                'icon_url' => $this->icon_url,
            ]);
            session()->flash('message', 'SDG updated successfully.');
        } else {
            Sdg::create([
                'number' => $this->number,
                'title' => $this->title,
                'description' => $this->description,
                'color_code' => $this->color_code,
                'icon_url' => $this->icon_url,
            ]);
            session()->flash('message', 'SDG created successfully.');
        }

        return redirect()->route('console.sdgs.index');
    }

    public function render()
    {
        return view('livewire.admin.sdg-form')->layout('layouts.dashboard');
    }
}
