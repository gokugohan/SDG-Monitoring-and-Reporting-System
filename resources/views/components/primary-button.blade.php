<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-brand-500 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:ring-offset-2 dark:focus:ring-offset-gray-900 disabled:opacity-50 transition-colors cursor-pointer']) }}>
    {{ $slot }}
</button>
