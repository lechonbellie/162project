<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Walking Distance from') }} {{ $stopDistance->stop->stop_name }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('On route') }} <a href="{{ route('routes.show', $stopDistance->stop->route) }}" class="underline">{{ $stopDistance->stop->route->route_name }}</a>
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('stop-distances.update', $stopDistance) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @if ($fromBuilding)
                        <input type="hidden" name="from" value="building">
                    @endif

                    @include('stop_distances._form', ['stopDistance' => $stopDistance])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Distance') }}</x-primary-button>
                        <a href="{{ $fromBuilding ? route('buildings.show', $stopDistance->building_id) : route('stops.show', $stopDistance->stop) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
