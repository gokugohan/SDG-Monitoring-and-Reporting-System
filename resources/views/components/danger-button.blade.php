<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-error-600 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-error-700 focus:outline-none focus:ring-2 focus:ring-error-500/20 focus:ring-offset-2 dark:focus:ring-offset-gray-900 disabled:opacity-50 transition-colors cursor-pointer']) }}>
    {{ $slot }}
</button>
