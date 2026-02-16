@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-medium text-gray-700 dark:text-gray-300']) }}>
    {{ $value ?? $slot }}
</label>
