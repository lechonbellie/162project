{{--
    "Where do you need to go?" search. Submits to the Buildings list; a single match
    jumps straight to that building's "How to get here" page.
    Pass $buildingNames (for suggestions) and optionally $value.
--}}
<form method="GET" action="{{ route('buildings.index') }}" role="search" class="flex flex-col gap-3 sm:flex-row">
    <label for="building-search" class="sr-only">{{ __('Search for a building') }}</label>
    <x-text-input id="building-search" name="q" type="search" class="block w-full"
        :value="$value ?? ''" list="building-names" autocomplete="off"
        placeholder="{{ __('Search a building, e.g. Main Library') }}" />
    <datalist id="building-names">
        @foreach ($buildingNames as $name)
            <option value="{{ $name }}"></option>
        @endforeach
    </datalist>
    <x-primary-button class="justify-center">{{ __('Find') }}</x-primary-button>
</form>
