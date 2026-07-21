<x-guest-layout>
    <h1 class="text-center text-2xl">Update Languages</h1>
    <form method="POST" action="{{ route('languages.update', $language->id) }}">
        @csrf
        @method('put')
        <!-- Title Address -->
        <div>
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="$language->title" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <div class="flex items-center justify-center mt-4">
            <x-primary-button class="ms-3">
                {{ __('Update') }}
            </x-primary-button>
            <a href="{{ route('languages.index') }}" class= "mx-4">Cancel</a>
        </div>
    </form>
</x-guest-layout>
