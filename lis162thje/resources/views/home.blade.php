<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Find your way around campus') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('See which stop to get off at for any building, and how far the walk is.') }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section aria-labelledby="search-heading" class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <h3 id="search-heading" class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Where do you need to go?') }}</h3>
                <p class="mt-1 mb-4 text-sm text-gray-600 dark:text-gray-400">{{ __('Search for a building, or browse all buildings and routes. No account needed.') }}</p>
                @include('partials.building-search')
            </section>

            @include('partials.stats')

            @include('partials.route-cards')

            <p class="px-4 sm:px-0 text-sm text-gray-600 dark:text-gray-400">
                <a href="{{ route('login') }}" class="underline hover:text-gray-900 dark:hover:text-gray-100">{{ __('Log in') }}</a>
                {{ __('or') }}
                <a href="{{ route('register') }}" class="underline hover:text-gray-900 dark:hover:text-gray-100">{{ __('create an account') }}</a>
                {{ __('to get your dashboard.') }}
            </p>
        </div>
    </div>
</x-app-layout>
