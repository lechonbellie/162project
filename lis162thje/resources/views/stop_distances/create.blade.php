<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add Walking Distance from') }} {{ $stop->stop_name }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('On route') }} <a href="{{ route('routes.show', $stop->route) }}" class="underline">{{ $stop->route->route_name }}</a>
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                @if ($buildings->isEmpty())
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Every building already has a walking distance from this stop.') }}
                        <a href="{{ route('buildings.create') }}" class="underline">{{ __('Add a building') }}</a>
                        {{ __('first, or edit an existing distance.') }}
                    </p>
                    <a href="{{ route('stops.show', $stop) }}" class="mt-4 inline-block text-sm underline text-gray-600 dark:text-gray-400">{{ __('Back to stop') }}</a>
                @else
                    <form method="POST" action="{{ route('stops.stop-distances.store', $stop) }}" class="space-y-6">
                        @csrf

                        @include('stop_distances._form', ['stopDistance' => null])

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save Distance') }}</x-primary-button>
                            <a href="{{ route('stops.show', $stop) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
