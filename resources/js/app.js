import './bootstrap';

// Livewire ships its own bundled copy of Alpine and boots it on
// DOMContentLoaded. A second `import Alpine from 'alpinejs'; Alpine.start()`
// here creates a competing instance that overwrites `window.Alpine`,
// which is what was breaking wire:navigate (its click-interception is
// registered as a directive on Livewire's own Alpine instance) and
// caused every link to fall back to a full page reload.
