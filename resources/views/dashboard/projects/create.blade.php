<x-guest-layout>
    <h1 class="text-center text-2xl">Add Projects</h1>
    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
        @csrf
        <!-- Title Address -->
        <div>
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>
        <!-- Description -->
        <div class="mt-4">
            <x-input-label for="description" :value="__('Description')" />

            <textarea id="description" name="description"
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                rows="5">{{ old('description') }}</textarea>

            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>
        <!-- Link Address -->
        <div>
            <x-input-label for="link" :value="__('Link')" />
            <x-text-input id="link" class="block mt-1 w-full" type="text" name="link" :value="old('link')"  autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('link')" class="mt-2" />
        </div>
        <!-- Img Address -->
        <div class="mt-4">
            <input type="file" name="img">
        </div>


        <div class="flex items-center justify-center mt-4">

            <x-primary-button class="ms-3">
                {{ __('Create') }}
            </x-primary-button>
            <a href="{{ route('projects.index') }}" class="mx-4">Cancel</a>
        </div>
    </form>
</x-guest-layout>
