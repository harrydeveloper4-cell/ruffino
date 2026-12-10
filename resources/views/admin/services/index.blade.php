@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Services Management</h1>
            <p class="text-sm text-slate-500 mt-1">Manage the services offered on the website.</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
            + Add New Service
        </a>
    </div>

    <!-- Services Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table id="servicesTable" class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S#NO</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Requests</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($services as $service)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">{{ $service->title }}</td>

                            <td class="px-6 py-4 text-sm text-slate-600 max-w-md">
                                {{ $service->description ? \Illuminate\Support\Str::limit($service->description, 90) : '—' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <span class="px-2 py-0.5 bg-slate-100 rounded-md text-xs font-bold text-slate-700">{{ $service->requests_count }}</span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1.5">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="inline-block text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this service?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">No services found.</td>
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
        $('#servicesTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                searchPlaceholder: "Search services...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: { previous: "Previous", next: "Next" }
            },
            dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>'
        });
    });
</script>
@endpush
