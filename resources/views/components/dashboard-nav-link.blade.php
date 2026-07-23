@props(['active', 'href'])

@php
    $classes = ($active ?? false)
        ? 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-brand-50 text-brand-600 dark:bg-white/5 dark:text-brand-400 transition-colors cursor-pointer'
        : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-white transition-colors cursor-pointer';
@endphp

<a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $classes]) }} :class="!sidebarExpanded && 'lg:justify-center'" x-bind:title="!sidebarExpanded ? '{{ $slot }}' : null">
    <span class="w-5 h-5 flex items-center justify-center shrink-0">{{ $icon }}</span>
    <span x-show="sidebarExpanded" x-transition:enter="transition-opacity duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="whitespace-nowrap">{{ $slot }}</span>
</a>
