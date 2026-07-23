@props(['field', 'sortField', 'sortDirection', 'align' => 'left'])
<th wire:click="sortBy('{{ $field }}')"
    class="cursor-pointer select-none px-4 py-3 text-{{ $align }} text-xs font-medium text-gray-500 dark:text-gray-400 transition hover:text-gray-700 dark:hover:text-gray-200">
    <span class="inline-flex items-center gap-1 {{ $align === 'right' ? 'flex-row-reverse' : '' }}">
        {{ $slot }}
        <span class="flex flex-col -space-y-1">
            <svg class="h-2.5 w-2.5 {{ $sortField === $field && $sortDirection === 'asc' ? 'text-brand-600 dark:text-brand-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 01.7.29l3 3a1 1 0 01-1.4 1.42L10 5.42 7.7 7.7a1 1 0 01-1.4-1.42l3-3A1 1 0 0110 3z" clip-rule="evenodd" />
            </svg>
            <svg class="h-2.5 w-2.5 {{ $sortField === $field && $sortDirection === 'desc' ? 'text-brand-600 dark:text-brand-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 17a1 1 0 01-.7-.29l-3-3a1 1 0 111.4-1.42l2.3 2.3 2.3-2.3a1 1 0 111.4 1.42l-3 3A1 1 0 0110 17z" clip-rule="evenodd" />
            </svg>
        </span>
    </span>
</th>
