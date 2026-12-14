{{-- One walkable-building row. Pass $key, $row (old or current values), $buildings and $selectClass. --}}
@php
    $errorKeys = ["distances.$key.building_id", "distances.$key.walking_distance_m", "distances.$key.walking_time_minutes"];
@endphp
<div data-distance-row class="grid grid-cols-12 gap-3 items-start">
    <div class="col-span-12 sm:col-span-6">
        <label for="distance-{{ $key }}-building" class="sr-only">{{ __('Building') }}</label>
        <select id="distance-{{ $key }}-building" name="distances[{{ $key }}][building_id]" class="{{ $selectClass }}">
            <option value="">{{ __('Choose a building…') }}</option>
            @foreach ($buildings as $building)
                <option value="{{ $building->id }}" @selected((string) ($row['building_id'] ?? '') === (string) $building->id)>{{ $building->building_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-span-5 sm:col-span-2">
        <label for="distance-{{ $key }}-m" class="sr-only">{{ __('Walking distance in meters') }}</label>
        <x-text-input id="distance-{{ $key }}-m" name="distances[{{ $key }}][walking_distance_m]" type="number" min="0" step="0.01"
            class="block w-full text-sm" :value="$row['walking_distance_m'] ?? ''" placeholder="m" />
    </div>
    <div class="col-span-5 sm:col-span-3">
        <label for="distance-{{ $key }}-min" class="sr-only">{{ __('Walking time in minutes') }}</label>
        <x-text-input id="distance-{{ $key }}-min" name="distances[{{ $key }}][walking_time_minutes]" type="number" min="0" step="1"
            class="block w-full text-sm" :value="$row['walking_time_minutes'] ?? ''" placeholder="min" />
    </div>
    <div class="col-span-2 sm:col-span-1 pt-2 text-right">
        <button type="button" data-distance-remove class="text-sm text-red-600 dark:text-red-400 hover:underline">{{ __('Remove') }}</button>
    </div>
    @foreach ($errorKeys as $errorKey)
        <x-input-error class="col-span-12 -mt-2" :messages="$errors->get($errorKey)" />
    @endforeach
</div>
