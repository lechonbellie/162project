{{-- Shared fields for the create and edit building forms. Pass $building (or null). --}}
<div>
    <x-input-label for="building_name" :value="__('Building name')" />
    <x-text-input id="building_name" name="building_name" type="text" class="mt-1 block w-full"
        :value="old('building_name', $building?->building_name)" required maxlength="150" autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('building_name')" />
</div>

<div>
    <x-input-label for="building_type" :value="__('Building type (optional)')" />
    <x-text-input id="building_type" name="building_type" type="text" class="mt-1 block w-full"
        :value="old('building_type', $building?->building_type)" maxlength="50" placeholder="e.g. Academic, Library, Dormitory" />
    <x-input-error class="mt-2" :messages="$errors->get('building_type')" />
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="latitude" :value="__('Latitude (optional)')" />
        <x-text-input id="latitude" name="latitude" type="text" inputmode="decimal" class="mt-1 block w-full"
            :value="old('latitude', $building?->latitude)" placeholder="e.g. 14.6537" />
        <x-input-error class="mt-2" :messages="$errors->get('latitude')" />
    </div>

    <div>
        <x-input-label for="longitude" :value="__('Longitude (optional)')" />
        <x-text-input id="longitude" name="longitude" type="text" inputmode="decimal" class="mt-1 block w-full"
            :value="old('longitude', $building?->longitude)" placeholder="e.g. 121.0685" />
        <x-input-error class="mt-2" :messages="$errors->get('longitude')" />
    </div>
</div>

<div>
    <x-input-label for="description" :value="__('Description (optional)')" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $building?->description) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
