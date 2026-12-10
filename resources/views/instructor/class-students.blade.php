@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Class Students</h1>
                <p class="text-white-50 mb-0">{{ $class->title }} — publish results and upload certificate documents below.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <!-- Class summary -->
        <div class="p-4 bg-white rounded-4 shadow-sm border border-light mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-1" style="color:var(--primary-navy);">{{ $class->title }}</h5>
                    <div class="small text-secondary">
                        {{ $class->date ? $class->date->format('d M Y') : '—' }}
                        @if($class->start_time)
                            · {{ date('h:i A', strtotime($class->start_time)) }}
                            @if($class->end_time) — {{ date('h:i A', strtotime($class->end_time)) }} @endif
                        @endif
                        · {{ $bookings->count() }} student(s)
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    @php
                        $statusStyles = [
                            'scheduled' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                            'completed' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                            'cancelled' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
                        ];
                    @endphp
                    <span class="badge rounded-pill border px-3 py-2 {{ $statusStyles[$class->status] ?? 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle' }}">
                        {{ ucfirst($class->status ?? 'scheduled') }}
                    </span>
                    <a href="{{ route('instructor.my-schedule') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill ms-2">Back to Schedule</a>
                </div>
            </div>
        </div>

        @if($class->status !== 'completed')
            <div class="alert alert-warning rounded-4">
                Mark this class as <strong>conducted</strong> from your schedule before publishing results.
            </div>
        @endif

        @forelse($bookings as $booking)
            <div class="p-4 bg-white rounded-4 shadow-sm border border-light mb-3">
                <div class="row g-4">
                    <!-- Student info -->
                    <div class="col-lg-4">
                        <div class="fw-bold" style="color:var(--primary-navy);">{{ $booking->user->name ?? '—' }}</div>
                        <div class="small text-secondary">{{ $booking->user->email ?? '' }}</div>
                        <div class="small text-secondary mt-1">
                            Preferred contact: {{ ucfirst($booking->preferred_contact ?? '—') }}
                        </div>
                        <div class="mt-2">
                            @php
                                $paymentStyles = [
                                    'paid' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                                    'pending' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    'failed' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
                                    'cancelled' => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
                                ];
                            @endphp
                            <span class="badge rounded-pill border {{ $paymentStyles[$booking->payment_status] ?? 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle' }}">
                                Payment: {{ ucfirst($booking->payment_status ?? 'pending') }}
                            </span>
                            @if($booking->status === 'cancelled')
                                <span class="badge rounded-pill border bg-danger-subtle text-danger-emphasis border-danger-subtle">Booking cancelled</span>
                            @endif
                        </div>
                    </div>

                    <!-- Result form -->
                    <div class="col-lg-4">
                        <form method="POST" action="{{ route('instructor.bookings.result', $booking) }}">
                            @csrf
                            <label class="form-label small fw-bold text-dark">Publish Result</label>
                            <input type="text" name="result_grade" value="{{ old('result_grade', $booking->result_grade) }}"
                                   placeholder="Grade (e.g. A, Pass)" maxlength="20" required
                                   class="form-control form-control-sm rounded-3 mb-2">
                            <textarea name="result_remarks" rows="2" maxlength="1000" placeholder="Remarks (optional)"
                                      class="form-control form-control-sm rounded-3 mb-2">{{ old('result_remarks', $booking->result_remarks) }}</textarea>
                            <button type="submit" class="btn btn-success btn-sm px-3"
                                    {{ $class->status === 'completed' ? '' : 'disabled' }}>
                                {{ $booking->result_grade ? 'Update Result' : 'Publish Result' }}
                            </button>
                            @if($booking->result_published_at)
                                <div class="small text-secondary mt-2">Published {{ $booking->result_published_at->format('d M Y, h:i A') }}</div>
                            @endif
                        </form>
                    </div>

                    <!-- Certificate form -->
                    <div class="col-lg-4">
                        <form method="POST" action="{{ route('instructor.bookings.certificate', $booking) }}" enctype="multipart/form-data">
                            @csrf
                            <label class="form-label small fw-bold text-dark">Certificate Document</label>
                            <input type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png" required
                                   class="form-control form-control-sm rounded-3 mb-2">
                            <button type="submit" class="btn btn-primary-custom btn-sm px-3">
                                {{ $booking->certificate_path ? 'Replace Certificate' : 'Upload Certificate' }}
                            </button>
                            @if($booking->certificate_path)
                                <div class="small text-secondary mt-2">
                                    Uploaded: {{ $booking->certificate_name ?: 'certificate' }}
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-5 bg-white rounded-4 shadow-sm border border-light text-center text-secondary">
                No students have booked this class yet.
            </div>
        @endforelse
    </div>
</section>

@endsection
