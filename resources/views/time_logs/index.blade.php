<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Time Logs') }}: {{ $trainer->name }}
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
                <div class="flex flex-wrap gap-3 items-end">
                    <form method="GET" action="{{ route('trainers.time-logs.index', $trainer) }}" class="flex flex-wrap gap-3 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Search</label>
                            <input
                                type="text"
                                name="q"
                                value="{{ $filters['q'] ?? '' }}"
                                class="mt-1 block w-64 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="notes/date"
                            />
                        </div>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Filter
                        </button>
                    </form>
                </div>

                <div class="flex gap-2 flex-wrap">
                    <a href="{{ route('trainers.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Back
                    </a>

                    @if (Auth::check() && Auth::user()->hasPermission('create_time_log'))
                        <a href="{{ route('trainers.time-logs.create', $trainer) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            + Add log
                        </a>
                    @endif
                </div>
            </div>

            <div class="mb-4 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-sm text-gray-500">Total hours (all logs)</div>
                    <div class="text-2xl font-semibold text-gray-900">{{ number_format($totalHours, 2) }}h</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <table class="table-auto w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2">Date</th>
                                <th class="py-2">Start</th>
                                <th class="py-2">End</th>
                                <th class="py-2">Hours</th>
                                <th class="py-2">Notes</th>
                                <th class="py-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($timeLogs as $log)
                                <tr>
                                    <td class="py-2">{{ $log->date?->format('Y-m-d') ?? $log->date }}</td>
                                    <td class="py-2">{{ $log->start_time ? substr($log->start_time, 0, 5) : '-' }}</td>
                                    <td class="py-2">{{ $log->end_time ? substr($log->end_time, 0, 5) : '-' }}</td>
                                    <td class="py-2">{{ number_format($log->hours_worked, 2) }}h</td>
                                    <td class="py-2 max-w-xs">{{ $log->notes ?? '-' }}</td>
                                    <td class="py-2 text-right">
                                        <div class="flex justify-end gap-2 flex-wrap">
                                            @if (Auth::check() && Auth::user()->hasPermission('edit_time_log'))
                                                <a href="{{ route('time-logs.edit', $log) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                    Edit
                                                </a>
                                            @endif

                                            @if (Auth::check() && Auth::user()->hasPermission('delete_time_log'))
                                                <form method="POST" action="{{ route('time-logs.destroy', $log) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-800 font-medium"
                                                            onclick="return confirm('Delete this time log?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-gray-500">No logs yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $timeLogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

