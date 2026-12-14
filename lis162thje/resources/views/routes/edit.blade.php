<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Route') }}: {{ $route->route_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('routes.update', $route) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('routes._form', ['route' => $route])

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Update Route') }}</x-primary-button>
                        <a href="{{ route('routes.show', $route) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>

            @include('routes._stops')
        </div>
    </div>
</x-app-layout>
