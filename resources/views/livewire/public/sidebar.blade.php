<div class="border-b border-ink-200 bg-white dark:border-ink-800 dark:bg-ink-900">
    <div class="mx-auto max-w-screen-2xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-2.5" role="navigation" aria-label="{{ __('Sustainable Development Goals') }}">
            <span class="shrink-0 pr-1 text-[11px] font-semibold uppercase tracking-wide text-ink-400 dark:text-ink-500">{{ __('Goals') }}</span>

            @foreach($sdgs as $sdg)
                @php $isActive = request()->is('sdgs/' . $sdg->slug); @endphp
                <a href="{{ route('public.sdgs.detail', $sdg) }}" wire:navigate
                    class="flex shrink-0 items-center gap-2 rounded-full border px-2.5 py-1.5 text-xs font-medium transition-colors {{ $isActive ? 'border-ink-900 bg-ink-900 text-white dark:border-white dark:bg-white dark:text-ink-900' : 'border-ink-200 text-ink-600 hover:border-ink-300 hover:bg-ink-50 dark:border-ink-700 dark:text-ink-300 dark:hover:bg-white/5' }}">
                    <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg->number . '.png') }}" alt="" class="h-5 w-5 shrink-0 rounded">
                    <span class="whitespace-nowrap">{{ $sdg->number }}. {{ $sdg->title }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
