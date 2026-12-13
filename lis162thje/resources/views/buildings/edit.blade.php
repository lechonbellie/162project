<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Building') }}: {{ $building->building_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('buildings.update', $building) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('buildings._form', ['building' => $building])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Building') }}</x-primary-button>
                        <a href="{{ route('buildings.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
