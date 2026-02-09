<div>
    <div class="mb-12">
        <h2 class="text-5xl font-black text-gray-900 dark:text-gray-100 tracking-tighter mb-4">{{ __('Discovery') }} <span
                class="text-indigo-600">{{ __('Portal') }}</span></h2>
        <p class="text-lg text-gray-500 font-medium max-w-2xl leading-relaxed">
            {{ __('Navigate through the collective intelligence of SDG indicators, sectors, and implementing agencies.') }}
        </p>
    </div>

    <!-- Enhanced Search Interface -->
    <div
        class="bg-white dark:bg-gray-900 rounded-[3rem] p-10 border border-gray-100 dark:border-gray-800 shadow-2xl shadow-gray-100/30 dark:shadow-none mb-16">
        <div class="relative group mb-10">
            <div
                class="absolute inset-y-0 left-0 pl-8 flex items-center pointer-events-none text-2xl group-focus-within:scale-110 transition-transform">
                🔍
            </div>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search indicators by code, title, or keywords...') }}"
                class="block w-full pl-20 pr-10 py-8 bg-gray-50 dark:bg-gray-800/50 border-none rounded-[2.5rem] text-xl font-black focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-inner placeholder:text-gray-300">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- SDG Filter -->
            <div class="flex flex-col gap-2">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest ml-4">{{ __('Target Goal') }}</span>
                <div class="relative">
                    <select wire:model.live="filterSdg"
                        class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-6 py-4 font-black text-sm focus:ring-2 focus:ring-indigo-500 transition appearance-none cursor-pointer">
                        <option value="">{{ __('All Categories') }}</option>
                        @foreach($sdgs as $sdg)
                            <option value="{{ $sdg->id }}">SDG {{ $sdg->number }}: {{ $sdg->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Category Filter -->
            <div class="flex flex-col gap-2">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest ml-4">{{ __('Operational Sector') }}</span>
                <select wire:model.live="filterCategory"
                    class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-6 py-4 font-black text-sm focus:ring-2 focus:ring-indigo-500 transition appearance-none cursor-pointer">
                    <option value="">{{ __('All Sectors') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Org Filter -->
            <div class="flex flex-col gap-2">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest ml-4">{{ __('Implementer') }}</span>
                <select wire:model.live="filterOrg"
                    class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-6 py-4 font-black text-sm focus:ring-2 focus:ring-indigo-500 transition appearance-none cursor-pointer">
                    <option value="">{{ __('All Agencies') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sort -->
            <div class="flex flex-col gap-2">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest ml-4">{{ __('Ranking Order') }}</span>
                <select wire:model.live="sortOrder"
                    class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-6 py-4 font-black text-sm focus:ring-2 focus:ring-indigo-500 transition appearance-none cursor-pointer">
                    <option value="asc">{{ __('By Goal (ASC)') }}</option>
                    <option value="desc">{{ __('By Goal (DESC)') }}</option>
                    <option value="latest">{{ __('Recent Updates') }}</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                {{ __('Analyzed Indicators') }} ({{ $indicators->total() }})
            </h3>
            <div class="flex items-center gap-4">
                <div wire:loading class="flex items-center gap-2 text-indigo-600 text-[10px] font-black animate-pulse">
                    <div class="w-2 h-2 rounded-full bg-indigo-600"></div>
                    {{ __('DYNAMIC UPDATING...') }}
                </div>
                <div class="flex bg-white dark:bg-gray-900 p-1 rounded-2xl border border-gray-100 dark:border-gray-800">
                    <button wire:click="$set('viewMode', 'grid')"
                        class="p-2 rounded-xl transition {{ $viewMode === 'grid' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-gray-400 hover:text-gray-600' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </button>
                    <button wire:click="$set('viewMode', 'list')"
                        class="p-2 rounded-xl transition {{ $viewMode === 'list' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-gray-400 hover:text-gray-600' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="{{ $viewMode === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8' : 'space-y-6' }}">
            @forelse($indicators as $indicator)
                <a href="{{ route('public.indicators.show', $indicator->id) }}" wire:navigate class="block group">
                    <div
                        class="bg-white dark:bg-gray-900 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-800 hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 relative overflow-hidden">
                        <!-- Goal Badge & Sector -->
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('assets/images/sdgs/sdg-' . $indicator->sdg->number . '.png') }}"
                                    alt="SDG {{ $indicator->sdg->number }}" class="w-10 h-10 rounded-lg shadow-md">
                                <div
                                    class="px-4 py-2 rounded-2xl bg-gray-50 dark:bg-gray-800 text-[10px] font-black text-gray-500 uppercase tracking-widest border border-gray-100 dark:border-gray-700">
                                    {{ __('Goal') }} {{ $indicator->sdg->number }}
                                </div>
                            </div>
                            <span
                                class="text-[10px] font-black uppercase text-indigo-600 opacity-60">{{ $indicator->category->name ?? __('Policy') }}</span>
                        </div>

                        <!-- Indicator Info -->
                        <div class="mb-10">
                            <div
                                class="text-[10px] font-black text-indigo-500 mb-2 tracking-[0.2em] group-hover:tracking-[0.3em] transition-all">
                                {{ $indicator->code }}
                            </div>
                            <h4
                                class="text-xl font-black text-gray-900 dark:text-gray-100 leading-tight group-hover:text-indigo-600 transition">
                                {{ $indicator->title }}
                            </h4>
                        </div>

                        <!-- Performance Metrics -->
                        <div class="flex items-end justify-between pt-8 border-t border-gray-50 dark:border-gray-800">
                            <div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">
                                    {{ $indicator->latestYear ?? 'VAL' }} {{ __('Score') }}
                                </div>
                                <div class="flex items-baseline gap-1">
                                    <span
                                        class="text-3xl font-black text-gray-900 dark:text-gray-100">{{ $indicator->latestValue ?? '0.0' }}</span>
                                    <span class="text-xs font-bold text-gray-400 italic">{{ __($indicator->unit) }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest text-white shadow-xl shadow-gray-100 {{ $indicator->performance_color_class }}">
                                    {{ $indicator->performance_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Decorative Indicator Progress Line -->
                        <div class="absolute bottom-0 left-0 h-1.5 transition-all duration-700 group-hover:opacity-100 opacity-30 {{ $indicator->performance_color_class }}"
                            style="width: {{ min(100, $indicator->progress_to_target ?? 0) }}%"></div>
                    </div>
                </a>
            @empty
                <div
                    class="col-span-full py-32 text-center bg-gray-50 dark:bg-gray-900 rounded-[4rem] border-4 border-dashed border-gray-100 dark:border-gray-800">
                    <div class="text-6xl mb-8 flex justify-center grayscale opacity-30">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-black text-gray-300 uppercase tracking-tighter">{{ __('No signals detected') }}</h3>
                    <p class="text-gray-400 mt-4 max-w-md mx-auto font-medium">{{ __('Refining your search parameters might reveal new insights into the indicators you are seeking.') }}</p>
                    <button wire:click="resetFilters"
                        class="mt-10 px-10 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-3xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-indigo-600 hover:text-white transition shadow-2xl">
                        {{ __('Reset Parameters') }}
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-20 flex justify-center pb-20">
        {{ $indicators->links() }}
    </div>
</div>
