<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Stop') }}: {{ $stop->stop_name }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('On route') }} <a href="{{ route('routes.show', $stop->route) }}" class="underline">{{ $stop->route->route_name }}</a>
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('stops.update', $stop) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('stops._form', ['stop' => $stop, 'defaultOrder' => $stop->stop_order])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Stop') }}</x-primary-button>
                        <a href="{{ route('stops.show', $stop) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
