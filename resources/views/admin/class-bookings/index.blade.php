@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Class Bookings</h1>
            <p class="text-sm text-slate-500 mt-1">Every seat booked by students, along with payment and result status.</p>
        </div>
        <a href="{{ route('admin.get-classes.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition shadow-sm">
            Back to Classes
        </a>
    </div>

    <!-- Bookings Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table id="bookingsTable" class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S#NO</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Class</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Payment</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Result</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Certificate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($bookings as $booking)
                        @php
                            $paymentStyles = [
                                'paid' => 'bg-emerald-100 text-emerald-700',
                                'pending' => 'bg-amber-100 text-amber-700',
                                'failed' => 'bg-rose-100 text-rose-700',
                                'cancelled' => 'bg-slate-100 text-slate-600',
                            ];
                            $statusStyles = [
                                'confirmed' => 'bg-emerald-100 text-emerald-700',
                                'pending' => 'bg-amber-100 text-amber-700',
                                'cancelled' => 'bg-rose-100 text-rose-700',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-900">{{ $booking->user->name ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $booking->user->email ?? '' }}</div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-900">{{ $booking->poolClass->title ?? '—' }}</div>
                                <div class="text-xs text-slate-500">
                                    Instructor: {{ $booking->poolClass->instructor->name ?? 'Unassigned' }}
                                </div>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                {{ ucfirst($booking->preferred_contact ?? '—') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $paymentStyles[$booking->payment_status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($booking->payment_status ?? 'pending') }}
                                </span>
                                <div class="text-xs text-slate-400 mt-1">{{ ucfirst($booking->merchant_type ?? '—') }}</div>
                                @if($booking->transaction_id)
                                    <div class="text-xs text-slate-400 truncate max-w-[160px]" title="{{ $booking->transaction_id }}">{{ $booking->transaction_id }}</div>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $statusStyles[$booking->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($booking->status ?? 'pending') }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($booking->result_grade)
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-700">{{ $booking->result_grade }}</span>
                                    @if($booking->result_remarks)
                                        <div class="text-xs text-slate-400 mt-1 max-w-[200px] truncate" title="{{ $booking->result_remarks }}">{{ $booking->result_remarks }}</div>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">Not published</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($booking->certificate_path)
                                    <a href="{{ route('student.certificates.download', $booking) }}"
                                       class="text-indigo-600 hover:text-indigo-800 font-semibold text-xs">Download</a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">No class bookings found.</td>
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
        $('#bookingsTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                searchPlaceholder: "Search bookings...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: { previous: "Previous", next: "Next" }
            },
            dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>'
        });
    });
</script>
@endpush
