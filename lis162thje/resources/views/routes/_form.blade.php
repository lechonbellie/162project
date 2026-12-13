{{-- Shared fields for the create and edit route forms. Pass $route (or null). --}}
<div>
    <x-input-label for="route_name" :value="__('Route name')" />
    <x-text-input id="route_name" name="route_name" type="text" class="mt-1 block w-full"
        :value="old('route_name', $route?->route_name)" required maxlength="100" autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('route_name')" />
</div>

<div>
    <x-input-label for="route_type" :value="__('Route type (optional)')" />
    <x-text-input id="route_type" name="route_type" type="text" class="mt-1 block w-full"
        :value="old('route_type', $route?->route_type)" maxlength="50" placeholder="e.g. Jeepney, Shuttle, Walking" />
    <x-input-error class="mt-2" :messages="$errors->get('route_type')" />
</div>

<div>
    <x-input-label for="description" :value="__('Description (optional)')" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $route?->description) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
