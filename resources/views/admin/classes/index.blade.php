@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Classes Management</h1>
            <p class="text-sm text-slate-500 mt-1">Manage available pool classes, schedules and pricing.</p>
        </div>
        <a href="{{ route('admin.get-classes.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
            + Add New Class
        </a>
    </div>

    <!-- Classes Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table id="classesTable" class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S#NO</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Instructor</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Schedule</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Bookings</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($classes as $class)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-900">{{ $class->title }}</div>
                                <div class="text-xs text-slate-500">{{ $class->description ? \Illuminate\Support\Str::limit($class->description, 50) : 'No description' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">{{ $class->type }}</span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                @if($class->instructor)
                                    {{ $class->instructor->name }}
                                @else
                                    <span class="text-xs text-amber-600 font-semibold">Unassigned</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900">USD {{ number_format($class->price, 2) }}</td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                {{ $class->date ? $class->date->format('d M Y') : '—' }}
                                @if($class->start_time)
                                    <span class="text-xs text-slate-400 block">Start Time: {{ \Illuminate\Support\Str::substr($class->start_time, 0, 5) }}</span>
                                @endif
                                @if($class->end_time)
                                    <span class="text-xs text-slate-400 block">End Time: {{ \Illuminate\Support\Str::substr($class->end_time, 0, 5) }}</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $statusStyles = [
                                        'scheduled' => 'bg-amber-100 text-amber-700',
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'cancelled' => 'bg-rose-100 text-rose-700',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusStyles[$class->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($class->status ?? 'scheduled') }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <span class="px-2 py-0.5 bg-slate-100 rounded-md text-xs font-bold text-slate-700">{{ $class->bookings_count }}</span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1.5">
                                <a href="{{ route('admin.get-classes.edit', $class) }}"
                                   class="inline-block text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition">Edit</a>
                                @if($class->status !== 'cancelled' && ! $class->hasEnded())
                                    <form action="{{ route('admin.get-classes.cancel', $class) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Cancel this class? Every paid student will receive 1 class credit.');">
                                        @csrf
                                        <button type="submit"
                                                class="text-amber-700 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition">Cancel Class</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.get-classes.destroy', $class) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this class?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-500">No classes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#classesTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                searchPlaceholder: "Search classes...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: { previous: "Previous", next: "Next" }
            },
            dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>'
        });
    });
</script>
@endpush
