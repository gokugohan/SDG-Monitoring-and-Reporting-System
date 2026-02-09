@props(['active', 'href'])

@php
    $classes = ($active ?? false)
        ? 'flex items-center gap-3 px-5 py-3.5 bg-indigo-600 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-indigo-500/20 transition-all border-l-4 border-white/40'
        : 'flex items-center gap-3 px-5 py-3.5 text-gray-400 hover:text-white hover:bg-indigo-500/10 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all border-l-4 border-transparent';
@endphp

<a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
    <span class="text-lg opacity-80">{{ $icon }}</span>
    <span>{{ $slot }}</span>
</a>