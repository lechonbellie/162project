<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Routes') }}
            </h2>
            @can('admin')
            <a href="{{ route('routes.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                {{ __('Add Route') }}
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @if ($routes->isEmpty())
                    <div class="p-6 text-gray-600 dark:text-gray-400">
                        {{ __('No routes yet.') }}
                        @can('admin')
                            <a href="{{ route('routes.create') }}" class="underline hover:text-gray-900 dark:hover:text-gray-100">{{ __('Add the first one') }}</a>.
                        @endcan
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-900/50">
                                <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th scope="col" class="px-6 py-3">{{ __('Name') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Type') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Stops') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Description') }}</th>
                                    @can('admin')
                                    <th scope="col" class="px-6 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-900 dark:text-gray-100">
                                @foreach ($routes as $route)
                                    <tr>
                                        <td class="px-6 py-4 font-medium">
                                            <a href="{{ route('routes.show', $route) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ $route->route_name }}</a>
                                        </td>
                                        <td class="px-6 py-4">{{ $route->route_type ?: '—' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('routes.show', $route) }}#stops" class="text-indigo-600 dark:text-indigo-400 hover:underline tabular-nums">
                                                {{ $route->stops->isEmpty() ? __('No stops yet') : trans_choice('View :count stop|View :count stops', $route->stops->count()) }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ \Illuminate\Support\Str::limit($route->description, 80) ?: '—' }}</td>
                                        @can('admin')
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <a href="{{ route('routes.edit', $route) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('routes.destroy', $route) }}" class="inline ms-4"
                                                onsubmit="return confirm('Delete {{ addslashes($route->route_name) }}?')">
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
        </div>
    </div>
</x-app-layout>
