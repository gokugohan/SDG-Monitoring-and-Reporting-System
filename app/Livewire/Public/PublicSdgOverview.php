<?php

namespace App\Livewire\Public;

use App\Models\Sdg;
use App\Models\User;
use Auth;
use Livewire\Component;

class PublicSdgOverview extends Component
{
    public $search = '';
    public $filterPerformance = '';
    public $viewMode = 'table'; // 'card' or 'table'

    public function setViewMode($mode)
    {
        $this->viewMode = $mode;
    }

    public function render()
    {
        $sdgs = Sdg::withCount('indicators')
            ->when($this->search, function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('number', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterPerformance, function ($q) {
                // Filter by performance label
                $q->whereRaw('CASE 
                    WHEN composite_score >= 100 THEN "Achiever"
                    WHEN composite_score >= 65 THEN "Front Runner"
                    WHEN composite_score >= 50 THEN "Performer"
                    ELSE "Aspirant"
                END = ?', [$this->filterPerformance]);
            })
            ->orderBy('number')
            ->get();

        return view('livewire.public.public-sdg-overview', [
            'sdgs' => $sdgs,
        ]);
    }
}
