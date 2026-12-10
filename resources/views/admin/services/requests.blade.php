@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Service Requests</h1>
        <p class="mt-1 text-sm text-slate-500">Review consulting and facility service requests.</p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Selected Service</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">First Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Last Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Work Email</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Phone Number</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Facility Location &amp; Requirements</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Assign Instructor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @php
                        $requestCount = $serviceRequests->sum(function ($service) {
                            return $service->requests->count();
                        });
                    @endphp

                    @if($requestCount > 0)
                        @foreach($serviceRequests as $service)
                            @foreach($service->requests as $request)
                                @php
                                    $nameParts = preg_split('/\s+/', trim($request->name), 2) ?: [];
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-900">{{ $service->title }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $nameParts[0] ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $nameParts[1] ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $request->email }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $request->phone }}</td>
                                    <td class="min-w-64 px-5 py-4 text-sm text-slate-600">
                                        <div>{{ $request->address }}</div>
                                        @if($request->describe)
                                            <div class="mt-1 text-xs text-slate-500">{{ $request->describe }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-slate-100 text-slate-700',
                                                'assigned' => 'bg-blue-100 text-blue-700',
                                                'in_progress' => 'bg-amber-100 text-amber-700',
                                                'rejected' => 'bg-rose-100 text-rose-700',
                                                'completed' => 'bg-emerald-100 text-emerald-700',
                                            ];
                                        @endphp
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses[$request->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td class="min-w-56 px-5 py-4">
                                        <form method="POST" action="{{ route('admin.services.requests.assign', $request) }}" class="flex items-center gap-2">
                                            @csrf
                                            <select
                                                name="instructor_id"
                                                aria-label="Assign instructor to service request"
                                                @disabled($request->status === 'completed')
                                                class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                                            >
                                                <option value="">Unassigned</option>
                                                @foreach($instructors as $instructor)
                                                    <option value="{{ $instructor->id }}" @selected((int) $request->instructor_id === (int) $instructor->id)>
                                                        {{ $instructor->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" @disabled($request->status === 'completed') class="whitespace-nowrap rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                                                Save
                                            </button>
                                        </form>
                                        @if($request->instructor)
                                            <p class="mt-2 text-xs text-emerald-700">Assigned to {{ $request->instructor->name }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">No service requests yet.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
