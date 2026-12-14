<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add a Stop Near') }} {{ $building->building_name }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Pick a stop riders can get off at and walk to this building from.') }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                @if ($routes->isEmpty())
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Every stop is already linked to this building, or there are no stops yet.') }}
                        <a href="{{ route('routes.index') }}" class="underline">{{ __('Add stops to a route') }}</a>
                        {{ __('first, or edit an existing distance.') }}
                    </p>
                    <a href="{{ route('buildings.show', $building) }}" class="mt-4 inline-block text-sm underline text-gray-600 dark:text-gray-400">{{ __('Back to building') }}</a>
                @else
                    <form method="POST" action="{{ route('buildings.stop-distances.store', $building) }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="stop_id" :value="__('Stop')" />
                            <select id="stop_id" name="stop_id" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">{{ __('Choose a stop…') }}</option>
                                @foreach ($routes as $route)
                                    <optgroup label="{{ $route->route_name }}">
                                        @foreach ($route->stops as $stop)
                                            <option value="{{ $stop->id }}" @selected((string) old('stop_id') === (string) $stop->id)>
                                                {{ $stop->stop_order }}. {{ $stop->stop_name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('stop_id')" />
                        </div>

                        @include('stop_distances._distance_fields', ['stopDistance' => null])

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save Distance') }}</x-primary-button>
                            <a href="{{ route('buildings.show', $building) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
