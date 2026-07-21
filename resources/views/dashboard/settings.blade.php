<x-guest-layout>
    <h1 class="text-center text-2xl">Add Skills</h1>
    <form method="POST" action="{{ route('settings') }}">
        @csrf
        @method('put')
        <!-- Site_Name Address -->
        <div class="mt-2">
            <x-input-label for="site_name" :value="__('Site_Name')" />
            <x-text-input id="site_name" class="block mt-1 w-full" type="text" name="site_name" :value="old('site_name', $settings['site_name'] ?? '')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
        </div>
        <!-- Facebook Address -->
        <div class="mt-2">
            <x-input-label for="facebook" :value="__('Facebook')" />
            <x-text-input id="facebook" class="block mt-1 w-full" type="text" name="facebook" :value="old('facebook', $settings['facebook'] ?? '')"  autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
        </div>
        <!-- Linkedin Address -->
        <div class="mt-2">
            <x-input-label for="linkedin" :value="__('Linkedin')" />
            <x-text-input id="linkedin" class="block mt-1 w-full" type="text" name="linkedin" :value="old('linkedin', $settings['linkedin'] ?? '')"  autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
        </div>
        <!-- Twitter Address -->
        <div class="mt-2">
            <x-input-label for="twitter" :value="__('Twitter')" />
            <x-text-input id="twitter" class="block mt-1 w-full" type="text" name="twitter" :value="old('twitter', $settings['twitter'] ?? '')"  autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('twitter')" class="mt-2" />
        </div>
        <!-- Github Address -->
        <div class="mt-2">
            <x-input-label for="github" :value="__('Github')" />
            <x-text-input id="github" class="block mt-1 w-full" type="text" name="github" :value="old('github', $settings['github'] ?? '')"  autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('github')" class="mt-2" />
        </div>


        <div class="flex items-center justify-center mt-4">

            <x-primary-button class="ms-3">
                {{ __('Save') }}
            </x-primary-button>
            <a href="{{ route('dashboard') }}" class="mx-4">Cancel</a>
        </div>
    </form>
</x-guest-layout>
