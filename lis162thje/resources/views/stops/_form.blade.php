{{-- Shared fields for the create and edit stop forms. Pass $stop (or null) and $defaultOrder. --}}
<p class="rounded-md bg-gray-50 dark:bg-gray-900/50 px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
    {{ __('A stop is where riders get on and off, such as a waiting shed or a curbside drop-off. It is not a building. After saving, you can link the buildings within walking distance of this stop.') }}
</p>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
    <div class="sm:col-span-3">
        <x-input-label for="stop_name" :value="__('Stop name')" />
        <x-text-input id="stop_name" name="stop_name" type="text" class="mt-1 block w-full"
            :value="old('stop_name', $stop?->stop_name)" required maxlength="150" autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('stop_name')" />
    </div>

    <div>
        <x-input-label for="stop_order" :value="__('Order on route')" />
        <x-text-input id="stop_order" name="stop_order" type="number" min="1" step="1" class="mt-1 block w-full"
            :value="old('stop_order', $stop?->stop_order ?? $defaultOrder)" required />
        <x-input-error class="mt-2" :messages="$errors->get('stop_order')" />
    </div>
</div>

<div>
    <x-input-label for="location_description" :value="__('Location description (optional)')" />
    <x-text-input id="location_description" name="location_description" type="text" class="mt-1 block w-full"
        :value="old('location_description', $stop?->location_description)" maxlength="255" placeholder="e.g. In front of the main gate" />
    <x-input-error class="mt-2" :messages="$errors->get('location_description')" />
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="latitude" :value="__('Latitude (optional)')" />
        <x-text-input id="latitude" name="latitude" type="text" inputmode="decimal" class="mt-1 block w-full"
            :value="old('latitude', $stop?->latitude)" placeholder="e.g. 14.6537" />
        <x-input-error class="mt-2" :messages="$errors->get('latitude')" />
    </div>

    <div>
        <x-input-label for="longitude" :value="__('Longitude (optional)')" />
        <x-text-input id="longitude" name="longitude" type="text" inputmode="decimal" class="mt-1 block w-full"
            :value="old('longitude', $stop?->longitude)" placeholder="e.g. 121.0685" />
        <x-input-error class="mt-2" :messages="$errors->get('longitude')" />
    </div>
</div>
