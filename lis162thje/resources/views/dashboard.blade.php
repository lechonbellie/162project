<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Hi, :name.', ['name' => Auth::user()->name]) }}
                </p>
            </div>

            @can('admin')
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('buildings.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        {{ __('Add Building') }}
                    </a>
                    <a href="{{ route('routes.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        {{ __('Add Route') }}
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section aria-labelledby="search-heading" class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <h3 id="search-heading" class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Where do you need to go?') }}</h3>
                <p class="mt-1 mb-4 text-sm text-gray-600 dark:text-gray-400">{{ __('Find a building to see which stop to get off at and how far the walk is.') }}</p>
                @include('partials.building-search')
            </section>

            @include('partials.stats')

            @isset($attention)
                @php
                    $gaps = [
                        [
                            'title' => __('Buildings no stop reaches'),
                            'hint' => __('Their “How to get here” is empty. Add a walking distance from a nearby stop.'),
                            'items' => $attention['unreachableBuildings'],
                            'label' => fn ($building) => $building->building_name,
                            'href' => fn ($building) => route('buildings.show', $building),
                        ],
                        [
                            'title' => __('Stops with no nearby buildings'),
                            'hint' => __('Add walking distances so riders know where this stop leads.'),
                            'items' => $attention['stopsWithoutBuildings'],
                            'label' => fn ($stop) => $stop->stop_name.' · '.$stop->route->route_name,
                            'href' => fn ($stop) => route('stops.show', $stop),
                        ],
                        [
                            'title' => __('Routes with no stops'),
                            'hint' => __('Add stops so the route shows up in “How to get here”.'),
                            'items' => $attention['routesWithoutStops'],
                            'label' => fn ($route) => $route->route_name,
                            'href' => fn ($route) => route('routes.show', $route),
                        ],
                    ];
                    $missingCoordinates = $attention['buildingsMissingCoordinates'] + $attention['stopsMissingCoordinates'];
                    $allClear = collect($gaps)->every(fn ($gap) => $gap['items']->isEmpty()) && $missingCoordinates === 0;
                @endphp

                <section aria-labelledby="attention-heading" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-6 pt-6">
                        <h3 id="attention-heading" class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Needs attention') }}
                            <span class="ms-2 rounded bg-indigo-100 dark:bg-indigo-900/60 px-1.5 py-0.5 align-middle text-xs font-semibold text-indigo-700 dark:text-indigo-300">{{ __('Admin') }}</span>
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Gaps in the data, so you know what to fill in next.') }}</p>
                    </div>

                    @if ($allClear)
                        <p class="p-6 text-sm text-gray-600 dark:text-gray-400">{{ __('Everything is linked up. Nothing needs attention.') }}</p>
                    @else
                        <div class="mt-4 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($gaps as $gap)
                                @continue($gap['items']->isEmpty())
                                <div class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $gap['title'] }}
                                        <span class="ms-1 tabular-nums text-amber-600 dark:text-amber-400">({{ $gap['items']->count() }})</span>
                                    </p>
                                    <p class="mt-0.5 text-sm text-gray-600 dark:text-gray-400">{{ $gap['hint'] }}</p>
                                    <ul class="mt-2 flex flex-wrap gap-2 text-sm">
                                        @foreach ($gap['items']->take(8) as $item)
                                            <li>
                                                <a href="{{ $gap['href']($item) }}"
                                                    class="inline-block rounded-md border border-gray-300 dark:border-gray-600 px-2 py-1 text-gray-700 dark:text-gray-300 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400">
                                                    {{ $gap['label']($item) }}
                                                </a>
                                            </li>
                                        @endforeach
                                        @if ($gap['items']->count() > 8)
                                            <li class="px-2 py-1 text-gray-500 dark:text-gray-400">{{ __('+:count more', ['count' => $gap['items']->count() - 8]) }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endforeach

                            @if ($missingCoordinates > 0)
                                <div class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ __('Missing coordinates') }}
                                        <span class="ms-1 tabular-nums text-amber-600 dark:text-amber-400">({{ $missingCoordinates }})</span>
                                    </p>
                                    <p class="mt-0.5 text-sm text-gray-600 dark:text-gray-400">
                                        {{ trans_choice(':count building|:count buildings', $attention['buildingsMissingCoordinates']) }}
                                        {{ __('and') }}
                                        {{ trans_choice(':count stop|:count stops', $attention['stopsMissingCoordinates']) }}
                                        {{ __('have no latitude or longitude. They are only needed for a future map.') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif
                </section>
            @endisset

            @include('partials.route-cards')
        </div>
    </div>
</x-app-layout>
