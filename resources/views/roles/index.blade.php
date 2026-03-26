<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-end justify-between gap-4 flex-wrap mb-4">
                <form method="GET" action="{{ route('roles.index') }}" class="flex gap-3 items-end flex-wrap">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Search</label>
                        <input
                            type="text"
                            name="q"
                            value="{{ $filters['q'] ?? '' }}"
                            class="mt-1 block w-64 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="role name"
                        >
                    </div>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Filter
                    </button>
                </form>

                @if (Auth::check() && Auth::user()->hasPermission('create_role'))
                    <a href="{{ route('roles.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        + Add role
                    </a>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <table class="table-auto w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Permissions</th>
                                <th class="py-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($roles as $role)
                                <tr>
                                    <td class="py-2">{{ $role->name }}</td>
                                    <td class="py-2">{{ $role->permissions_count }}</td>
                                    <td class="py-2 text-right">
                                        <div class="flex justify-end gap-2 flex-wrap">
                                            @if (Auth::check() && Auth::user()->hasPermission('edit_role'))
                                                <a href="{{ route('roles.edit', $role) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                    Edit
                                                </a>
                                            @endif

                                            @if (Auth::check() && Auth::user()->hasPermission('delete_role'))
                                                <form method="POST" action="{{ route('roles.destroy', $role) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-800 font-medium"
                                                            onclick="return confirm('Delete this role?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

