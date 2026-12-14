{{-- Distance and time inputs shared by every walking-distance form. Pass $stopDistance (or null). --}}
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
