@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Instructor Requests</h1>
        <p class="text-sm text-slate-500 mt-1">Review students who have requested to become instructors.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Student</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Published Results</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Requested</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($applications as $application)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-slate-900">{{ $application->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $application->user->email }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                @forelse($application->user->classBookings as $booking)
                                    <div>{{ $booking->poolClass->title ?? 'Class' }}: <strong>{{ $booking->result_grade }}</strong></div>
                                @empty
                                    <span class="text-slate-400">No published results</span>
                                @endforelse
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ ($application->submitted_at ?? $application->created_at)->format('d M Y, h:i A') }}</td>
                            <td class="px-5 py-4">
                                @php
                                    $statusStyles = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'approved' => 'bg-emerald-100 text-emerald-700',
                                        'rejected' => 'bg-rose-100 text-rose-700',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusStyles[$application->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($application->status === 'pending')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.instructor-applications.approve', $application) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.instructor-applications.reject', $application) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-right text-xs text-slate-500">
                                        {{ $application->reviewed_at?->format('d M Y, h:i A') ?? '—' }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">No instructor requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
