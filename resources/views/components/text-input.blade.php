@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-gray-300 dark:border-gray-700 dark:bg-white/5 dark:text-gray-100 text-sm focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 transition-colors']) }}>
