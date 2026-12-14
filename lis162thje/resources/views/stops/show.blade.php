<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $stop->stop_name }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Stop') }} {{ $stop->stop_order }} {{ __('on') }}
                    <a href="{{ route('routes.show', $stop->route) }}" class="underline hover:text-gray-900 dark:hover:text-gray-100">{{ $stop->route->route_name }}</a>
                </p>
            </div>
            @can('admin')
                <div class="flex items-center gap-3">
                    <a href="{{ route('stops.edit', $stop) }}"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        {{ __('Edit Stop') }}
                    </a>
                    <form method="POST" action="{{ route('stops.destroy', $stop) }}"
                        onsubmit="return confirm('Delete {{ addslashes($stop->stop_name) }} and its walking distances?')">
                        @csrf
                        @method('DELETE')
                        <x-danger-button>{{ __('Delete Stop') }}</x-danger-button>
                    </form>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Location') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $stop->location_description ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Coordinates') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100 tabular-nums">
                            @if ($stop->latitude !== null && $stop->longitude !== null)
                                {{ $stop->latitude }}, {{ $stop->longitude }}
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Route type') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $stop->route->route_type ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between px-6 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Nearby buildings') }}</h3>
                    @can('admin')
                        <a href="{{ route('stops.stop-distances.create', $stop) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                            {{ __('+ Add walking distance') }}
                        </a>
                    @endcan
                </div>

                @if ($stop->stopDistances->isEmpty())
                    <p class="p-6 text-sm text-gray-600 dark:text-gray-400">{{ __('No walking distances recorded for this stop yet.') }}</p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th scope="col" class="px-6 py-3">{{ __('Building') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Walking distance') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Walking time') }}</th>
                                    @can('admin')
                                        <th scope="col" class="px-6 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-900 dark:text-gray-100">
                                @foreach ($stop->stopDistances as $distance)
                                    <tr>
                                        <td class="px-6 py-4 font-medium">
                                            <a href="{{ route('buildings.show', $distance->building) }}" class="hover:underline">{{ $distance->building->building_name }}</a>
                                        </td>
                                        <td class="px-6 py-4 text-right tabular-nums">{{ rtrim(rtrim(number_format($distance->walking_distance_m, 2), '0'), '.') }} m</td>
                                        <td class="px-6 py-4 text-right tabular-nums">{{ $distance->walking_time_minutes !== null ? $distance->walking_time_minutes.' min' : '—' }}</td>
                                        @can('admin')
                                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                                <a href="{{ route('stop-distances.edit', $distance) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('Edit') }}</a>
                                                <form method="POST" action="{{ route('stop-distances.destroy', $distance) }}" class="inline ms-4"
                                                    onsubmit="return confirm('Remove the walking distance to {{ addslashes($distance->building->building_name) }}?')">
                                                    @csrf
                                                    @method('DELETE')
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

            <a href="{{ route('routes.show', $stop->route) }}" class="inline-block text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                &larr; {{ __('Back to') }} {{ $stop->route->route_name }}
            </a>
        </div>
    </div>
</x-app-layout>
