{{-- The route's stops, in order, with add/edit/delete for admins. Pass $route (stops loaded). --}}
<section id="stops" aria-labelledby="stops-heading" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg scroll-mt-6">
    <div class="flex items-center justify-between px-6 pt-6">
        <h3 id="stops-heading" class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Stops') }}</h3>
        @can('admin')
            <a href="{{ route('routes.stops.create', $route) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                {{ __('+ Add stop') }}
            </a>
        @endcan
    </div>

    @if ($route->stops->isEmpty())
        <p class="p-6 text-sm text-gray-600 dark:text-gray-400">{{ __('This route has no stops yet.') }}</p>
    @else
        <ol class="mt-4 divide-y divide-gray-200 dark:divide-gray-700 text-sm">
            @foreach ($route->stops as $stop)
                <li class="flex items-start gap-4 px-6 py-4">
                    <span class="tabular-nums text-gray-500 dark:text-gray-400">{{ $stop->stop_order }}.</span>
                    <div class="flex-1">
                        <a href="{{ route('stops.show', $stop) }}" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">{{ $stop->stop_name }}</a>
                        @if ($stop->location_description)
                            <p class="text-gray-600 dark:text-gray-400">{{ $stop->location_description }}</p>
                        @endif
                        <p class="mt-1 text-gray-600 dark:text-gray-400">
                            <span class="font-medium text-gray-500 dark:text-gray-400">{{ __('Walk to:') }}</span>
                            @forelse ($stop->stopDistances as $distance)
                                <a href="{{ route('buildings.show', $distance->building) }}" class="text-gray-900 dark:text-gray-100 hover:underline">{{ $distance->building->building_name }}</a>
                                <span class="tabular-nums">({{ rtrim(rtrim(number_format($distance->walking_distance_m, 2), '0'), '.') }} m)</span>@if (! $loop->last)<span aria-hidden="true">,</span>@endif
                            @empty
                                <span class="italic">{{ __('no buildings linked yet') }}</span>
                                @can('admin')
                                    · <a href="{{ route('stops.edit', $stop) }}#walkable-buildings" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('add walkable buildings') }}</a>
                                @endcan
                            @endforelse
                            @if ($stop->stopDistances->isNotEmpty())
                                @can('admin')
                                    · <a href="{{ route('stops.edit', $stop) }}#walkable-buildings" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('edit walkable buildings') }}</a>
                                @endcan
                            @endif
                        </p>
                    </div>
                    @can('admin')
                        <div class="whitespace-nowrap">
                            <a href="{{ route('stops.edit', $stop) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('stops.destroy', $stop) }}" class="inline ms-4"
                                onsubmit="return confirm('Delete {{ addslashes($stop->stop_name) }} and its walking distances?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">{{ __('Delete') }}</button>
                            </form>
                        </div>
                    @endcan
                </li>
            @endforeach
        </ol>
    @endif
</section>
