{{-- Totals with links to each list. Pass $stats. --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
    @foreach ([
        ['label' => __('Buildings'), 'count' => $stats['buildings'], 'href' => route('buildings.index')],
        ['label' => __('Routes'), 'count' => $stats['routes'], 'href' => route('routes.index')],
        ['label' => __('Stops'), 'count' => $stats['stops'], 'href' => route('routes.index')],
    ] as $tile)
        <a href="{{ $tile['href'] }}"
            class="block p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg hover:ring-2 hover:ring-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $tile['label'] }}</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-gray-900 dark:text-gray-100">{{ $tile['count'] }}</p>
        </a>
    @endforeach
</div>
