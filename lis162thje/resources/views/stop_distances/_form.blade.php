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

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="walking_distance_m" :value="__('Walking distance (meters)')" />
        <x-text-input id="walking_distance_m" name="walking_distance_m" type="number" min="0" step="0.01" class="mt-1 block w-full"
            :value="old('walking_distance_m', $stopDistance?->walking_distance_m)" required placeholder="e.g. 250" />
        <x-input-error class="mt-2" :messages="$errors->get('walking_distance_m')" />
    </div>

    <div>
        <x-input-label for="walking_time_minutes" :value="__('Walking time in minutes (optional)')" />
        <x-text-input id="walking_time_minutes" name="walking_time_minutes" type="number" min="0" step="1" class="mt-1 block w-full"
            :value="old('walking_time_minutes', $stopDistance?->walking_time_minutes)" placeholder="e.g. 4" />
        <x-input-error class="mt-2" :messages="$errors->get('walking_time_minutes')" />
    </div>
</div>
