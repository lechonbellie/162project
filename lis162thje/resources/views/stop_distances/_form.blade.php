{{-- Shared fields for the walking-distance forms. Pass $stopDistance (or null) and $buildings. --}}
<p class="rounded-md bg-gray-50 dark:bg-gray-900/50 px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
    {{ __('Riders who get off at this stop can walk to the building below. It will appear in that building’s “How to get here”.') }}
</p>

<div>
    <x-input-label for="building_id" :value="__('Building')" />
    <select id="building_id" name="building_id" required
        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
        <option value="">{{ __('Choose a building…') }}</option>
        @foreach ($buildings as $building)
            <option value="{{ $building->id }}" @selected((string) old('building_id', $stopDistance?->building_id) === (string) $building->id)>
                {{ $building->building_name }}
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('building_id')" />
</div>

@include('stop_distances._distance_fields')
