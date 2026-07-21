<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
            {{ __('Messages') }}
        </h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 p-6 text-gray-900">
                    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead class="text-xl text-white bg-slate-500 text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        name
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        email
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        phone
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        message
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr class="bg-neutral-primary border-b border-default">
                                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                            {{ $message->name }}
                                        </th>
                                        <td class="px-6 py-4">
                                            {{ $message->email }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $message->phone }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $message->message }}
                                        </td>
                                        <td class="px-6 py-4 flex gap-2">
                                            <a href="{{ route('messages.show', $message) }}">
                                                <button type="button" class="bg-blue-500 text-white p-2 px-4 rounded-xl">Show</button>
                                            </a>
                                            <form action="{{ route('messages.destroy', $message) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button onclick=" return confirm('Are you sure ? ')" class="bg-red-500 text-white p-2 px-4 rounded-xl">Delete</button>
                                            </form>
                                        </td></tr>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            No Data
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </div>
                    <div class="max-w-6xl mx-auto">
                        {{ $messages->links() }}
                    </div>
</x-app-layout>
