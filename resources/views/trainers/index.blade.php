<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trainers') }}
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
                <div>
                    <form method="GET" action="{{ route('trainers.index') }}" class="flex flex-wrap gap-3 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Search</label>
                            <input
                                type="text"
                                name="q"
                                value="{{ $filters['q'] ?? '' }}"
                                class="mt-1 block w-64 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="name/email/phone"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select
                                name="status"
                                class="mt-1 block w-40 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">All</option>
                                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Role</label>
                            <select
                                name="role_id"
                                class="mt-1 block w-48 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">All</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(($filters['role_id'] ?? '') == $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Filter
                        </button>
                    </form>
                </div>

                @if (Auth::check() && Auth::user()->hasPermission('create_trainer'))
                    <a href="{{ route('trainers.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        + Add trainer
                    </a>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <table class="table-auto w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Email</th>
                                <th class="py-2">Phone</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Role</th>
                                <th class="py-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($trainers as $trainer)
                                <tr>
                                    <td class="py-2">{{ $trainer->name }}</td>
                                    <td class="py-2">{{ $trainer->email }}</td>
                                    <td class="py-2">{{ $trainer->phone ?? '-' }}</td>
                                    <td class="py-2">
                                        @if ($trainer->status === 'active')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-green-50 text-green-700 border border-green-200">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-50 text-gray-700 border border-gray-200">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="py-2">{{ $trainer->role?->name }}</td>
                                    <td class="py-2 text-right">
                                        <div class="flex justify-end gap-2 flex-wrap">
                                            @if (Auth::check() && Auth::user()->hasPermission('view_logs'))
                                                <a href="{{ route('trainers.time-logs.index', $trainer) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                    Logs
                                                </a>
                                            @endif
                                            @if (Auth::check() && Auth::user()->hasPermission('edit_trainer'))
                                                <a href="{{ route('trainers.edit', $trainer) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                    Edit
                                                </a>
                                            @endif
                                            @if (Auth::check() && Auth::user()->hasPermission('delete_trainer'))
                                                <form method="POST" action="{{ route('trainers.destroy', $trainer) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium"
                                                            onclick="return confirm('Delete this trainer?')">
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
                        {{ $trainers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

