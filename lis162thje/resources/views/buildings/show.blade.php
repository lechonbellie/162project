<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $building->building_name }}
                </h2>
                @if ($building->building_type)
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $building->building_type }}</p>
                @endif
            </div>
            @can('admin')
                <a href="{{ route('buildings.edit', $building) }}"
                    class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('Edit Building') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Coordinates') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100 tabular-nums">
                            @if ($building->latitude !== null && $building->longitude !== null)
                                {{ $building->latitude }}, {{ $building->longitude }}
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $building->description ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between px-6 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('How to get here') }}</h3>
                    @can('admin')
                        <a href="{{ route('buildings.stop-distances.create', $building) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                            {{ __('+ Add nearby stop') }}
                        </a>
                    @endcan
                </div>
                <p class="px-6 mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Stops within walking distance, nearest first.') }}</p>

                @if ($building->stopDistances->isEmpty())
                    <p class="p-6 text-sm text-gray-600 dark:text-gray-400">{{ __('No stops have a walking distance to this building yet.') }}</p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th scope="col" class="px-6 py-3">{{ __('Get off at') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Route') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Walking distance') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Walking time') }}</th>
                                    @can('admin')
                                        <th scope="col" class="px-6 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-900 dark:text-gray-100">
                                @foreach ($building->stopDistances as $distance)
                                    <tr>
                                        <td class="px-6 py-4 font-medium">
                                            <a href="{{ route('stops.show', $distance->stop) }}" class="hover:underline">{{ $distance->stop->stop_name }}</a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('routes.show', $distance->stop->route) }}" class="hover:underline">{{ $distance->stop->route->route_name }}</a>
                                            @if ($distance->stop->route->route_type)
                                                <span class="text-gray-500 dark:text-gray-400">· {{ $distance->stop->route->route_type }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right tabular-nums">{{ rtrim(rtrim(number_format($distance->walking_distance_m, 2), '0'), '.') }} m</td>
                                        <td class="px-6 py-4 text-right tabular-nums">{{ $distance->walking_time_minutes !== null ? $distance->walking_time_minutes.' min' : '—' }}</td>
                                        @can('admin')
                                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                                <a href="{{ route('stop-distances.edit', [$distance, 'from' => 'building']) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('Edit') }}</a>
                                                <form method="POST" action="{{ route('stop-distances.destroy', $distance) }}" class="inline ms-4"
                                                    onsubmit="return confirm('Remove the walking distance from {{ addslashes($distance->stop->stop_name) }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="from" value="building">
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">{{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <a href="{{ route('buildings.index') }}" class="inline-block text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                &larr; {{ __('Back to all buildings') }}
            </a>
        </div>
    </div>
</x-app-layout>
