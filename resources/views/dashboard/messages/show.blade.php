<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
            {{ __('Messages') }}
        </h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 p-6 text-gray-900">
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default ">
            <p ><span class="font-bold">name : </span>{{ $message->name }}</p>
            <p ><span class="font-bold">email :</span> {{ $message->email }}</p>
            <p ><span class="font-bold">phone :</span> {{ $message->phone }}</p>
            <p class="p-4 m-4 text-2xl">{{ $message->message }}</p>
        </div>
    </div>
</x-app-layout>
