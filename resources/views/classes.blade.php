@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Classes</h1>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">BOOKING FLOW</span>
            <h1 class="section-title">Choose class format and lock an available seat</h1>
            <p class="section-desc">
                Only open dates are selectable. Full dates stay visible for transparency but can no longer be booked.
            </p>
        </div>

        <div class="row g-4 mt-2">
            <!-- Left: Class Format Switcher -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h4 class="fw-bold mb-2" style="color:var(--primary-navy); font-size:1.15rem;">Class format</h4>
                    <p class="text-secondary mb-3" style="font-size:0.85rem;">Switch between online and onsite offerings.</p>

                    <!-- Toggle Pills -->
                    <div class="p-1 bg-light rounded-pill d-flex mb-4 border border-light" role="tablist">
                        <button class="btn w-50 rounded-pill py-2 fw-bold text-dark active-tab-btn" id="tab-online" onclick="switchFormat('online')">
                            Online
                        </button>
                        <button class="btn w-50 rounded-pill py-2 fw-bold text-secondary" id="tab-onsite" onclick="switchFormat('onsite')">
                            Onsite
                        </button>
                    </div>

                    <!-- Dynamic Explanation text -->
                    <div id="format-desc-online">
                        <p class="text-secondary mb-4" style="font-size:0.88rem; line-height:1.6;">
                            Online classes run more frequently and support students who need flexible scheduling. Attendance, recording, and credits remain tied to the student dashboard.
                        </p>
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">
                            Maximum 50 seats
                        </span>
                    </div>

                    <div id="format-desc-onsite" class="d-none">
                        <p class="text-secondary mb-4" style="font-size:0.88rem; line-height:1.6;">
                            Onsite classes use fixed venue capacity, stronger attendance validation, and in-person classroom scheduling.
                        </p>
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">
                            Venue-based scheduling
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Available class dates cards -->
            <div class="col-lg-8">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h4 class="fw-bold mb-2" style="color:var(--primary-navy); font-size:1.15rem;">Available class dates</h4>
                    <p class="text-secondary mb-4" style="font-size:0.85rem;">Select a date to continue registration.</p>

                    <!-- ONLINE DATES CONTAINER -->
                    <div id="dates-online" class="row g-3">
                        @foreach($classes as $class)
                            @if($class->type == 'online')
                            @php
                                $isPast = $class->date && $class->date->lt(\Carbon\Carbon::today());
                            @endphp
                            <div class="col-md-6">
                                @if(!$isPast)
                                    <a href="{{ route('student.class-booking', \Illuminate\Support\Facades\Crypt::encrypt($class->id)) }}" class="text-decoration-none">
                                @endif
                                    <div class="booking-date-card p-3 rounded-4 border border-light h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h5 class="fw-bold m-0" style="color:var(--primary-navy);">{{ $class->title }}</h5>
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill fw-bold" style="font-size:0.7rem;">{{ $class->available_seats }} seats left</span>
                                        </div>
                                        <small class="text-muted d-block mb-2">{{ $class->date ? $class->date->format('d M Y') : '—' }}</small>
                                        <small class="text-muted d-block mb-2">
                                            {{ date('h:i A', strtotime($class->start_time)) }}
                                            to
                                            {{ date('h:i A', strtotime($class->end_time)) }}
                                        </small>
                                        <div class="progress mb-3" style="height: 6px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: 65%;"></div>
                                        </div>
                                        <p class="text-secondary small m-0">{{ $class->description }}</p>
                                    </div>
                                @if(!$isPast)
                                    </a>
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- ONSITE DATES CONTAINER -->
                    <div id="dates-onsite" class="row g-3 d-none">
                        @foreach($classes as $class)
                            @if($class->type == 'onsite')
                            @php
                                $isPast = $class->date && $class->date->lt(\Carbon\Carbon::today());
                            @endphp
                            <div class="col-md-6">
                                @if(!$isPast)
                                    <a href="{{ route('student.class-booking', \Illuminate\Support\Facades\Crypt::encrypt($class->id)) }}" class="text-decoration-none">
                                @endif
                                <a href="{{ route('student.class-booking', \Illuminate\Support\Facades\Crypt::encrypt($class->id)) }}" class="text-decoration-none">
                                    <div class="booking-date-card p-3 rounded-4 border border-light h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h5 class="fw-bold m-0" style="color:var(--primary-navy);">{{ $class->title }}</h5>

                                            @if($class->available_seats > 0)
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill fw-bold" style="font-size:0.7rem;">{{ $class->available_seats }} seats left</span>
                                            @else
                                            <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded-pill fw-bold" style="font-size:0.7rem;">Full</span>
                                            @endif

                                        </div>
                                        <small class="text-muted d-block mb-2">{{ $class->date ? $class->date->format('d M Y') : '—' }}</small>
                                        <small class="text-muted d-block mb-2">
                                            {{ date('h:i A', strtotime($class->start_time)) }}
                                            to
                                            {{ date('h:i A', strtotime($class->end_time)) }}
                                        </small>
                                        <div class="progress mb-3" style="height: 6px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: 65%;"></div>
                                        </div>
                                        <p class="text-secondary small m-0">{{ $class->description }}</p>
                                    </div>
                                @if(!$isPast)
                                    </a>
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

        <script>
            function switchFormat(type) {
                var btnOnline = document.getElementById('tab-online');
                var btnOnsite = document.getElementById('tab-onsite');
                var descOnline = document.getElementById('format-desc-online');
                var descOnsite = document.getElementById('format-desc-onsite');
                var datesOnline = document.getElementById('dates-online');
                var datesOnsite = document.getElementById('dates-onsite');

                if (type === 'online') {
                    btnOnline.classList.add('active-tab-btn');
                    btnOnline.classList.remove('text-secondary');
                    btnOnsite.classList.remove('active-tab-btn');
                    btnOnsite.classList.add('text-secondary');
                    descOnline.classList.remove('d-none');
                    descOnsite.classList.add('d-none');
                    datesOnline.classList.remove('d-none');
                    datesOnsite.classList.add('d-none');
                } else {
                    btnOnsite.classList.add('active-tab-btn');
                    btnOnsite.classList.remove('text-secondary');
                    btnOnline.classList.remove('active-tab-btn');
                    btnOnline.classList.add('text-secondary');
                    descOnsite.classList.remove('d-none');
                    descOnline.classList.add('d-none');
                    datesOnsite.classList.remove('d-none');
                    datesOnline.classList.add('d-none');
                }
            }
        </script>
    </div>
</section>
@endsection