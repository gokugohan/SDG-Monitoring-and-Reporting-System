@props(['active', 'href'])

@php
    $classes = ($active ?? false)
        ? 'flex items-center gap-3 px-3 py-2 bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 rounded-lg text-sm font-medium transition'
        : 'flex items-center gap-3 px-3 py-2 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium transition';
@endphp

<a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
    <span class="w-5 h-5 flex items-center justify-center shrink-0">{{ $icon }}</span>
    <span>{{ $slot }}</span>
</a>
