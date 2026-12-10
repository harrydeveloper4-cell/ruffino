@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">My Classes</h1>
                <p class="text-white-50 mb-0">All classes you have booked, along with their payment and result status.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color:var(--primary-navy);">Booked Classes</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Dashboard</a>
                <a href="{{ route('classes') }}" class="btn btn-primary-custom btn-sm px-3">Browse Classes</a>
            </div>
        </div>

        <div class="bg-white rounded-4 shadow-sm border border-light overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Class</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Schedule</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Instructor</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Payment</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Result</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Certificate</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            @php
                                $paymentStyles = [
                                    'paid' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                                    'pending' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    'failed' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
                                    'cancelled' => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
                                ];
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-semibold" style="color:var(--primary-navy);">{{ $booking->poolClass->title ?? '—' }}</div>
                                    @if($booking->poolClass)
                                        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle">{{ ucfirst($booking->poolClass->type) }}</span>
                                    @endif
                                    @if($booking->status === 'cancelled')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis border border-danger-subtle">Cancelled</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 small text-secondary">
                                    @if($booking->poolClass)
                                        {{ $booking->poolClass->date ? $booking->poolClass->date->format('d M Y') : '—' }}<br>
                                        {{ $booking->poolClass->start_time ? date('h:i A', strtotime($booking->poolClass->start_time)) : '—' }}
                                        @if($booking->poolClass->end_time) — {{ date('h:i A', strtotime($booking->poolClass->end_time)) }} @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-4 py-3 small text-secondary">{{ $booking->poolClass->instructor->name ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill border {{ $paymentStyles[$booking->payment_status] ?? 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle' }}">
                                        {{ ucfirst($booking->payment_status ?? 'pending') }}
                                    </span>
                                    <div class="small text-secondary mt-1">{{ ucfirst($booking->merchant_type ?? '—') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($booking->result_grade)
                                        <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle">{{ $booking->result_grade }}</span>
                                    @else
                                        <span class="small text-secondary">Pending</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($booking->certificate_path)
                                        <a href="{{ route('student.certificates.download', $booking) }}" class="fw-semibold small">Download</a>
                                    @else
                                        <span class="small text-secondary">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if($booking->status !== 'cancelled' && $booking->payment_status === 'paid' && $booking->poolClass && $booking->poolClass->status !== 'cancelled' && ! $booking->poolClass->hasEnded())
                                        @if($booking->poolClass->type === 'online' && $booking->poolClass->jitsi_room)
                                            <a href="{{ route('classes.join', $booking->poolClass) }}" class="btn btn-primary-custom btn-sm px-3">
                                                Join Class
                                            </a>
                                        @elseif($booking->poolClass->type === 'onsite' && $booking->poolClass->location_link)
                                            <a href="{{ $booking->poolClass->location_link }}" target="_blank" rel="noopener noreferrer"
                                            class="btn btn-outline-primary btn-sm px-3">
                                                Location
                                            </a>
                                        @else
                                            <span class="small text-secondary">—</span>
                                        @endif
                                    @else
                                        <span class="small text-secondary">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-5 text-center text-secondary">
                                    You have not booked any class yet.
                                    <a href="{{ route('classes') }}" class="fw-semibold">Browse classes</a> to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
