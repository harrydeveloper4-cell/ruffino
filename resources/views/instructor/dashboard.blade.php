@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Instructor Dashboard</h1>
                <p class="text-white-50 mb-0">Welcome back, {{ auth()->user()->name }}. Manage your assigned classes, students, results and certificates.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <!-- Stats -->
        <div class="row g-3 g-md-4 mb-4">
            <div class="col-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Assigned Classes</div>
                    <div class="fw-bold mt-1" style="color:var(--primary-navy); font-size:1.75rem;">{{ $classes->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Upcoming</div>
                    <div class="fw-bold mt-1" style="color:var(--primary-navy); font-size:1.75rem;">{{ $upcoming->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Total Students</div>
                    <div class="fw-bold mt-1" style="color:var(--primary-navy); font-size:1.75rem;">{{ $totalStudents }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Results Pending</div>
                    <div class="fw-bold mt-1" style="color:var(--primary-navy); font-size:1.75rem;">{{ $pendingResults }}</div>
                </div>
            </div>
        </div>

        <div id="service-requests" class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color:var(--primary-navy);">Assigned Service Requests</h5>
        </div>

        <div class="bg-white rounded-4 shadow-sm border border-light overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Service / Customer</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Contact / Requirements</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Status</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serviceRequests as $serviceRequest)
                            @php
                                $serviceRequestStatus = [
                                    'pending' => 'bg-secondary-subtle text-secondary-emphasis',
                                    'assigned' => 'bg-primary-subtle text-primary-emphasis',
                                    'in_progress' => 'bg-warning-subtle text-warning-emphasis',
                                    'rejected' => 'bg-danger-subtle text-danger-emphasis',
                                    'completed' => 'bg-success-subtle text-success-emphasis',
                                ];
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-semibold" style="color:var(--primary-navy);">{{ $serviceRequest->service->title }}</div>
                                    <div class="small text-secondary">{{ $serviceRequest->name }}</div>
                                </td>
                                <td class="px-4 py-3 small text-secondary">
                                    <div>{{ $serviceRequest->email }} · {{ $serviceRequest->phone }}</div>
                                    <div class="mt-1">{{ $serviceRequest->address }}</div>
                                    @if($serviceRequest->describe)
                                        <div class="mt-1">{{ $serviceRequest->describe }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill {{ $serviceRequestStatus[$serviceRequest->status] ?? 'bg-secondary-subtle text-secondary-emphasis' }}">
                                        {{ ucfirst($serviceRequest->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    @if($serviceRequest->status === 'assigned')
                                        <form method="POST" action="{{ route('instructor.service-requests.accept', $serviceRequest) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('instructor.service-requests.decline', $serviceRequest) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                                        </form>
                                    @elseif($serviceRequest->status === 'in_progress')
                                        <form method="POST" action="{{ route('instructor.service-requests.complete', $serviceRequest) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary-custom btn-sm">Confirm Work Done</button>
                                        </form>
                                    @else
                                        <span class="small text-secondary">No action available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-5 text-center text-secondary">No service requests assigned to you.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color:var(--primary-navy);">Upcoming Classes</h5>
            <a href="{{ route('instructor.my-schedule') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">View Full Schedule</a>
        </div>

        <div class="bg-white rounded-4 shadow-sm border border-light overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Class</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Schedule</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-center">Students</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcoming as $class)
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
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('instructor.class-students', $class) }}" class="btn btn-primary-custom btn-sm px-3">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-5 text-center text-secondary">No upcoming classes assigned to you yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <h5 class="fw-bold mb-3" style="color:var(--primary-navy);">Completed Classes</h5>
        <div class="bg-white rounded-4 shadow-sm border border-light overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Class</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase">Date</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-center">Students</th>
                            <th class="px-4 py-3 text-secondary small text-uppercase text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($completed as $class)
                            <tr>
                                <td class="px-4 py-3 fw-semibold" style="color:var(--primary-navy);">{{ $class->title }}</td>
                                <td class="px-4 py-3 small text-secondary">{{ $class->date ? $class->date->format('d M Y') : '—' }}</td>
                                <td class="px-4 py-3 text-center fw-bold">{{ $class->bookings_count }}</td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('instructor.class-students', $class) }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">Results & Certificates</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-5 text-center text-secondary">No completed classes yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
