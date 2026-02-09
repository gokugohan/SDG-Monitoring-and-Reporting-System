<?php

namespace App\Livewire\Public;

use App\Models\Sdg;
use Livewire\Component;

class Sidebar extends Component
{
    public function render()
    {
        return view('livewire.public.sidebar', [
            'sdgs' => Sdg::orderBy('number')->get()
        ]);
    }
}
