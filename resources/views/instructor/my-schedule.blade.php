@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">My Schedule</h1>
                <p class="text-white-50 mb-0">All classes assigned to you, along with their status and booked students.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color:var(--primary-navy);">Assigned Classes</h5>
            <a href="{{ route('instructor.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Back to Dashboard</a>
        </div>

        <div class="bg-white rounded-4 shadow-sm border border-light overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Class</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Schedule</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-center">Students</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Status</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $class)
                            @php
                                $statusStyles = [
                                    'scheduled' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    'completed' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                                    'cancelled' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
                                ];
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-semibold" style="color:var(--primary-navy);">{{ $class->title }}</div>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle">{{ ucfirst($class->type) }}</span>
                                </td>
                                <td class="px-4 py-3 small text-secondary">
                                    {{ $class->date ? $class->date->format('d M Y') : '—' }}<br>
                                    {{ $class->start_time ? date('h:i A', strtotime($class->start_time)) : '—' }}
                                    @if($class->end_time) — {{ date('h:i A', strtotime($class->end_time)) }} @endif
                                </td>
                                <td class="px-4 py-3 text-center fw-bold">{{ $class->bookings_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill border {{ $statusStyles[$class->status] ?? 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle' }}">
                                        {{ ucfirst($class->status ?? 'scheduled') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-flex flex-wrap justify-content-end gap-2">
                                        @if($class->status !== 'cancelled' && ! $class->hasEnded())
                                            @if($class->type === 'online' && $class->jitsi_room)
                                                <a href="{{ route('classes.join', $class) }}" class="btn btn-info text-white btn-sm px-3">
                                                    Start Live Class
                                                </a>
                                            @elseif($class->type === 'onsite' && $class->location_link)
                                                <a href="{{ $class->location_link }}" target="_blank" rel="noopener noreferrer"
                                                class="btn btn-outline-primary btn-sm px-3">
                                                    View Location
                                                </a>
                                            @endif
                                        @endif
                                        <a href="{{ route('instructor.class-students', $class) }}" class="btn btn-primary-custom btn-sm px-3">Students</a>

                                        @if($class->status !== 'completed' && $class->status !== 'cancelled' && ! $class->hasEnded())
                                            <form method="POST" action="{{ route('instructor.classes.conduct', $class) }}"
                                                  onsubmit="return confirm('Mark this class as conducted? You can publish results afterwards.');">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm px-3">Mark Conducted</button>
                                            </form>
                                        @endif

                                        @if($class->status !== 'cancelled' && ! $class->hasEnded())
                                            <form method="POST" action="{{ route('instructor.classes.cancel', $class) }}"
                                                  onsubmit="return confirm('Cancel this class? Every paid student will receive 1 class credit.');">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill">Cancel</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-5 text-center text-secondary">No classes assigned to you yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
