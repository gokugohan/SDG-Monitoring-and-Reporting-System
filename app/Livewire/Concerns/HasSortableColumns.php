<?php

namespace App\Livewire\Concerns;

trait HasSortableColumns
{
    // Each consuming component must declare its own
    // `public $sortField` and `public $sortDirection` properties
    // (with its own default sort field), since a trait-level
    // property declaration would conflict with per-component defaults.

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        if (method_exists($this, 'resetPage')) {
            $this->resetPage();
        }
    }
}
