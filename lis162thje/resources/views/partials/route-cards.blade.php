{{-- One card per route: type, number of stops, first → last stop. Pass $routes (with stops loaded). --}}
<section aria-labelledby="routes-heading">
    <h3 id="routes-heading" class="mb-4 text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Routes') }}</h3>

    @if ($routes->isEmpty())
        <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg text-sm text-gray-600 dark:text-gray-400">
            {{ __('No routes yet.') }}
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ($routes as $route)
                <a href="{{ route('routes.show', $route) }}"
                    class="block p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    <div class="flex items-baseline justify-between gap-4">
                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $route->route_name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            @if ($route->route_type){{ $route->route_type }} · @endif{{ trans_choice(':count stop|:count stops', $route->stops->count()) }}
                        </p>
                    </div>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        @if ($route->stops->isEmpty())
                            {{ __('No stops yet') }}
                        @elseif ($route->stops->count() === 1)
                            {{ $route->stops->first()->stop_name }}
                        @else
                            {{ $route->stops->first()->stop_name }} &rarr; {{ $route->stops->last()->stop_name }}
                        @endif
                    </p>
                </a>
            @endforeach
        </div>
    @endif
</section>
