{{--
    "Walkable buildings" section of the stop forms. Pass $stop (or null) and $buildings.
    Each row posts distances[key][building_id|walking_distance_m|walking_time_minutes].
    Rows are rendered here (so validation errors land on the right row); the small script
    below only adds rows from the <template> and removes rows.
--}}
@php
    $rows = old('distances', $stop
        ? $stop->stopDistances->mapWithKeys(fn ($d, $i) => [$i => [
            'building_id' => $d->building_id,
            'walking_distance_m' => rtrim(rtrim(number_format($d->walking_distance_m, 2, '.', ''), '0'), '.'),
            'walking_time_minutes' => $d->walking_time_minutes,
        ]])->all()
        : []);
    $selectClass = 'block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm';
@endphp

<section id="walkable-buildings" aria-labelledby="walkable-heading" class="space-y-3 border-t border-gray-200 dark:border-gray-700 pt-6">
    <div>
        <h3 id="walkable-heading" class="text-base font-medium text-gray-900 dark:text-gray-100">{{ __('Walkable buildings') }}</h3>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Buildings riders can walk to after getting off here. Each one shows this stop under its “How to get here”.') }}
        </p>
    </div>

    <div class="hidden sm:grid sm:grid-cols-12 sm:gap-3 text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
        <span class="sm:col-span-6">{{ __('Building') }}</span>
        <span class="sm:col-span-2">{{ __('Distance (m)') }}</span>
        <span class="sm:col-span-3">{{ __('Time (min, optional)') }}</span>
    </div>

    <div data-distance-rows class="space-y-3">
        @foreach ($rows as $key => $row)
            @include('stops._walkable_building_row', ['key' => $key, 'row' => $row])
        @endforeach
    </div>

    <p data-distance-empty class="text-sm italic text-gray-500 dark:text-gray-400 @if (count($rows)) hidden @endif">
        {{ __('No buildings linked yet.') }}
    </p>

    <button type="button" data-distance-add class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
        {{ __('+ Add building') }}
    </button>

    <template data-distance-template>
        @include('stops._walkable_building_row', ['key' => '__KEY__', 'row' => []])
    </template>
</section>

<script>
    (() => {
        const section = document.getElementById('walkable-buildings');
        const list = section.querySelector('[data-distance-rows]');
        const empty = section.querySelector('[data-distance-empty]');
        const template = section.querySelector('[data-distance-template]');
        let next = Date.now();

        const refresh = () => empty.classList.toggle('hidden', list.children.length > 0);

        section.querySelector('[data-distance-add]').addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__KEY__', 'n' + next++);
            list.insertAdjacentHTML('beforeend', html);
            list.lastElementChild.querySelector('select').focus();
            refresh();
        });

        list.addEventListener('click', (event) => {
            const button = event.target.closest('[data-distance-remove]');
            if (! button) return;
            button.closest('[data-distance-row]').remove();
            refresh();
        });
    })();
</script>
