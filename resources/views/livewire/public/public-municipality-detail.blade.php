<div>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-4 mb-4">
                <div
                    class="w-16 h-16 bg-indigo-600 rounded-2xl shadow-2xl flex items-center justify-center transform transition-transform hover:scale-105">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                        {{ $municipality->name }}
                    </h2>
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                        {{ __('Municipality Performance Dashboard') }} ({{ $municipality->code }})
                    </p>
                </div>
            </div>
            <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed max-w-3xl font-medium">
                {{ __('Detailed performance analysis of Sustainable Development Goals (SDGs) for the municipality of') }}
                {{ $municipality->name }}.
            </p>
        </div>

        <div
            class="flex items-center gap-4 bg-white dark:bg-gray-900 px-6 py-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-200/50 dark:shadow-none">
            <div class="text-right">
                <div class="text-[10px] font-black uppercase text-gray-400 mb-1">{{ __('Overall Composite Score') }}
                </div>
                <div class="text-3xl font-black text-indigo-600 leading-none">{{ round($overallScore, 1) }}</div>
            </div>
            <div class="h-10 w-[1px] bg-gray-100 dark:bg-gray-800 mx-2"></div>
            <span
                class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-white shadow-lg {{ $overallScore >= 85 ? 'bg-sdg-achieved' : ($overallScore >= 65 ? 'bg-sdg-challenges' : ($overallScore >= 50 ? 'bg-sdg-significant' : 'bg-sdg-major')) }}">
                {{ $overallScore >= 85 ? __('SDG Achieved') : ($overallScore >= 65 ? __('Challenges Remain') : ($overallScore >= 50 ? __('Significant Challenges') : __('Major Challenges'))) }}
            </span>
        </div>
    </div>

    <!-- SDG Performance Grid -->
    <div class="mb-12">
        <h3
            class="text-xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tight mb-6 flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
            </span>
            {{ __('Goal Performance Matrix') }}
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-9 gap-4">
            @foreach($sdgs as $sdg)
                <a href="{{ route('public.sdgs.detail', $sdg['id']) }}" wire:navigate class="group">
                    <div
                        class="bg-white dark:bg-gray-900 p-4 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-lg shadow-gray-100/50 dark:shadow-none transition-all duration-300 group-hover:shadow-xl group-hover:scale-105 group-hover:border-indigo-500 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 {{ $sdg['performance_bg_class'] }}"></div>
                        <img src="{{ asset('assets/images/sdgs/sdg-' . $sdg['number'] . '.png') }}"
                            alt="SDG {{ $sdg['number'] }}" class="w-10 h-10 mx-auto mb-3 rounded-lg shadow-md">
                        <div class="text-xl font-black text-gray-900 dark:text-gray-100 leading-none mb-1">
                            {{ round($sdg['score']) }}</div>
                        <div class="text-[8px] font-black uppercase text-gray-400 tracking-wider truncate px-1">
                            {{ __($sdg['performance_label']) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Detailed Indicator Analysis -->
    <div
        class="bg-white dark:bg-gray-900 p-10 rounded-[3rem] border border-gray-100 dark:border-gray-800 shadow-xl shadow-gray-100/50 dark:shadow-none">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div>
                <h3 class="text-2xl font-black text-gray-900 dark:text-gray-100 uppercase tracking-tighter">
                    {{ __('Indicator Data Drill-down') }}
                </h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                    {{ __('Detailed metrics and monitoring for') }} {{ $municipality->name }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <div class="relative">
                    <input type="text" wire:model.live="search" placeholder="{{ __('Search code or title...') }}"
                        class="w-64 bg-gray-50 dark:bg-gray-800/50 border-none rounded-2xl pl-10 pr-4 py-3 text-xs font-bold focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <select wire:model.live="filterSdg"
                    class="bg-gray-50 dark:bg-gray-800/50 border-none rounded-2xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-indigo-500 transition shadow-sm appearance-none pr-10">
                    <option value="">{{ __('All Goals') }}</option>
                    @foreach($allSdgs as $s)
                        <option value="{{ $s->id }}">SDG {{ $s->number }}: {{ $s->title }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterStatus"
                    class="bg-gray-50 dark:bg-gray-800/50 border-none rounded-2xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-indigo-500 transition shadow-sm appearance-none pr-10">
                    <option value="">{{ __('All Statuses') }}</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->id }}">{{ __($st->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-100 dark:border-gray-800">
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-gray-400">
                            {{ __('Goal') }}
                        </th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-gray-400">
                            {{ __('Indicator') }}
                        </th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                            {{ __('Latest Value') }}
                        </th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                            {{ __('Score') }}
                        </th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-gray-400">
                            {{ __('Status') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($indicators as $indicator)
                        <tr
                            class="border-b border-gray-50 dark:border-gray-800/50 hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-5">
                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}" alt=""
                                    class="w-8 h-8 rounded shadow-sm">
                            </td>
                            <td class="px-6 py-5">
                                <a href="{{ route('public.indicators.show', $indicator->id) }}" wire:navigate class="flex flex-col group">
                                    <span
                                        class="text-sm font-black text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 transition">{{ $indicator->title }}</span>
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ $indicator->code }}</span>
                                </a>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex flex-col">
                                    <span
                                        class="text-lg font-black text-gray-900 dark:text-gray-100">{{ $indicator->latest_value ?? '—' }}</span>
                                    <span
                                        class="text-[10px] font-black uppercase text-gray-400">{{ $indicator->unit }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 bg-gray-100 dark:bg-gray-800 h-2 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-1000 ease-out {{ $indicator->performance_color_class }}"
                                            style="width: {{ min(100, $indicator->performance_score) }}%"></div>
                                    </div>
                                    <span
                                        class="text-sm font-black text-gray-900 dark:text-gray-100">{{ round($indicator->performance_score) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span
                                    class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest text-white shadow-lg {{ $indicator->performance_color_class }}">
                                    {{ $indicator->performance_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>