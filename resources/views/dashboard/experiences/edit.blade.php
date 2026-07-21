<x-guest-layout>
    <h1 class="text-center text-2xl">Update experience</h1>
    <form method="POST" action="{{ route('experiences.update', $experience->id) }}">
        @csrf
        @method('put')
        <!-- Title Address -->
        <div>
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="$experience->title" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Company -->
        <div class="mt-4">
            <x-input-label for="company" :value="__('Company')" />

            <x-text-input id="company" class="block mt-1 w-full" type="text" name="company" required
                autocomplete="current-company" :value=" $experience->company " />

            <x-input-error :messages="$errors->get('company')" class="mt-2" />
        </div>
        <!-- Location -->
        <div class="mt-4">
            <x-input-label for="location" :value="__('Location')" />

            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location"
                autocomplete="current-location" :value=" $experience->location " />

            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>
        <!-- start_date -->
        <div class="mt-4">
            <x-input-label for="start_date" :value="__('start_date')" />

            <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date"
                autocomplete="current-start_date" required :value=" $experience->start_date " />

            <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
        </div>
        <!-- end_date -->
        <div class="mt-4">
            <x-input-label for="end_date" :value="__('end_date')" />

            <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date"
                autocomplete="current-end_date" required :value=" $experience->end_date " />

            <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
        </div>
        <!-- Description -->
        <div class="mt-4">
            <x-input-label for="description" :value="__('Description')" />

            <textarea id="description" name="description"
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                rows="5">{{ $experience->description }}</textarea>

            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="flex items-center justify-center mt-4">
            <x-primary-button class="ms-3">
                {{ __('Update') }}
            </x-primary-button>
            <a href="{{ route('experiences.index') }}" class= "mx-4">Cancel</a>
        </div>
    </form>
</x-guest-layout>
