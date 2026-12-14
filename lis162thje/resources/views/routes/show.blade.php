<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $route->route_name }}
            </h2>
            @can('admin')
            <a href="{{ route('routes.edit', $route) }}"
                class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                {{ __('Edit Route') }}
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                    <div>
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Type') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100">{{ $route->route_type ?: '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt>
                        <dd class="mt-1 text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $route->description ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            @include('routes._stops')

            <a href="{{ route('routes.index') }}" class="inline-block text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                &larr; {{ __('Back to all routes') }}
            </a>
        </div>
    </div>
</x-app-layout>
