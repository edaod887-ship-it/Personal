<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
            {{ __('Projects') }}
            <a href="{{ route('projects.create') }}">
                <button class="bg-green-500 p-2 rounded-xl text-gray-100 text-sm ">Add Projects</button>
            </a>
        </h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 p-6 text-gray-900">
                    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead class="text-xl text-white bg-slate-500 text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                                <tr>
                                    {{-- title description img link --}}
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        title
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        img
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        link
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($projects as $project)
                                    <tr class="bg-neutral-primary border-b border-default">
                                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                            {{ $project->title }}
                                        </th>
                                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                            <img class="w-20 h-20 " src="{{ asset("$project->img") }}" alt="">
                                        </th>
                                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                            {{ $project->link }}
                                        </th>
                                        <td class="px-6 py-4 flex gap-2">
                                            <a href="{{ route('projects.edit', $project) }}">
                                                <button type="button" class="bg-green-500 text-white p-2 px-4 rounded-xl">Edit</button>
                                            </a>
                                            <form action="{{ route('projects.destroy', $project) }}" method="post">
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
                        {{ $projects->links() }}
                    </div>
</x-app-layout>
