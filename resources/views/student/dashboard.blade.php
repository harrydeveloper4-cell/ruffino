@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Student Dashboard</h1>
                <p class="text-white-50 mb-0">Welcome back, {{ $user->name }}. Track your classes, credits, results and certificates.</p>
            </div>
            
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">

        <!-- Credits wallet + Upcoming class -->
        <div class="row g-4 mb-4">
            <!-- Credits Wallet -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="text-secondary small fw-bold text-uppercase">Credits Wallet</div>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <span class="fw-bold" style="color:var(--primary-navy); font-size:2.25rem; line-height:1;">{{ (int) $user->credits }}</span>
                        <span class="text-secondary small">class credit(s)</span>
                    </div>
                    <p class="text-secondary small mb-0 mt-3">
                        When a class you paid for is cancelled before its end time, you receive 1 class credit. Use a credit to book your next class without paying.
                    </p>
                </div>
            </div>

            <!-- Upcoming Class -->
            <div class="col-lg-8">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-secondary small fw-bold text-uppercase mb-0">Upcoming Class</div>
                        <a href="{{ route('student.my-classes') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">My Classes</a>
                    </div>

                    @if($upcoming && $upcoming->poolClass && $upcoming->poolClass->startsAt())
                        @php
                            $upcomingClass = $upcoming->poolClass;
                            
                            $startAt = $upcomingClass->startsAt();
                        @endphp
                        <h5 class="fw-bold mb-1" style="color:var(--primary-navy);">{{ $upcomingClass->title }}</h5>
                        <div class="small text-secondary mb-3">
                            {{ $startAt->format('d M Y, h:i A') }}
                            @if($upcomingClass->end_time)
                                — {{ date('h:i A', strtotime($upcomingClass->end_time)) }}
                            @endif
                            @if($upcomingClass->instructor)
                                · Instructor: {{ $upcomingClass->instructor->name }}
                            @endif
                        </div>

                        <div class="p-3 rounded-4 border border-primary-subtle bg-primary-subtle">
                            <div class="small text-primary-emphasis fw-bold text-uppercase">Starts in {{ $startAt }}</div>

                            <div id="class-countdown"
                                class="fw-bold"
                                style="color:var(--primary-navy); font-size:1.5rem;"
                                data-start="{{ $startAt->copy()->timezone('Asia/Karachi')->format('Y-m-d\TH:i:sP') }}">
                                —
                            </div>
                            {{--
                            <div id="class-countdown" class="fw-bold" style="color:var(--primary-navy); font-size:1.5rem;"
                                 data-start="{{ $startAt->toIso8601String() }}">—</div>
                            --}}
                        </div>
                    @else
                        <p class="text-secondary mb-0">You have no upcoming class. 
                            <a href="{{ route('classes') }}" class="fw-semibold">Browse classes</a> to book your next session.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Result box + Certificate Center -->
        <div class="row g-4">
            <!-- Result Box -->
            <div class="col-lg-7">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h5 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.05rem;">Result Box</h5>

                    @forelse($results as $booking)
                        <div class="border border-light rounded-4 p-3 mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold" style="color:var(--primary-navy);">{{ $booking->poolClass->title ?? 'Class' }}</div>
                                    <div class="small text-secondary">
                                        {{ $booking->poolClass && $booking->poolClass->date ? $booking->poolClass->date->format('d M Y') : '—' }}
                                    </div>
                                </div>
                                <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2">
                                    {{ $booking->result_grade }}
                                </span>
                            </div>
                            @if($booking->result_remarks)
                                <p class="small text-secondary mb-0 mt-2">{{ $booking->result_remarks }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-secondary mb-0">No results published yet. Results appear here after your instructor publishes them.</p>
                    @endforelse
                </div>
            </div>

            <!-- Certificate Center -->
            <div class="col-lg-5">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h5 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.05rem;">Certificate Center</h5>

                    @forelse($certificates as $booking)
                        <div class="d-flex justify-content-between align-items-center border border-light rounded-4 p-3 mb-3">
                            <div class="me-2">
                                <div class="fw-semibold" style="color:var(--primary-navy);">{{ $booking->poolClass->title ?? 'Class' }}</div>
                                <div class="small text-secondary text-truncate" style="max-width:200px;">{{ $booking->certificate_name ?: 'Certificate' }}</div>
                            </div>
                            <a href="{{ route('student.certificates.download', $booking) }}"
                               class="btn btn-primary-custom btn-sm px-3">Download</a>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">No certificates available yet. Your certificate will appear here once your instructor uploads it.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Instructor Application -->
        <div class="row g-4 mt-1">
            <div class="col-12">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h5 class="fw-bold mb-2" style="color:var(--primary-navy); font-size:1.05rem;">Become an Instructor</h5>
                            <p class="text-secondary mb-0">
                                Once your result is published, you can request admin approval to become an instructor.
                            </p>
                        </div>

                        @if($instructorApplication?->status === 'pending')
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">Request pending admin approval</span>
                        @elseif($canApplyForInstructor)
                            <form method="POST" action="{{ route('student.apply-instructor.submit') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary-custom px-4">
                                    {{ $instructorApplication?->status === 'rejected' ? 'Apply Again' : 'Request to Become an Instructor' }}
                                </button>
                            </form>
                        @else
                            <span class="text-secondary small">Available after your result is published.</span>
                        @endif
                    </div>
                    @if($instructorApplication?->status === 'rejected')
                        <p class="small text-danger mb-0 mt-3">Your previous request was not approved. You may submit another request.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>
{{--
<script>
    (function () {
        var el = document.getElementById('class-countdown');
        if (!el) { return; }
        var target = new Date(el.dataset.start).getTime();
        if (isNaN(target)) { return; }

        function tick() {
            var diff = target - Date.now();
            if (diff <= 0) {
                el.textContent = 'Class has started';
                return;
            }
            var totalSeconds = Math.floor(diff / 1000);
            var days = Math.floor(totalSeconds / 86400);
            var hours = Math.floor((totalSeconds % 86400) / 3600);
            var minutes = Math.floor((totalSeconds % 3600) / 60);
            var seconds = totalSeconds % 60;
            el.textContent = (days > 0 ? days + 'd ' : '') + hours + 'h ' + minutes + 'm ' + seconds + 's';
        }

        tick();
        setInterval(tick, 1000);
    })();
</script>
--}}
<script>
(function () {
    var el = document.getElementById('class-countdown');
    if (!el) return;

    var target = new Date(el.dataset.start).getTime();

    if (isNaN(target)) {
        el.textContent = 'Invalid class start time';
        return;
    }

    function tick() {
        var diff = target - Date.now();

        if (diff <= 0) {
            el.textContent = 'Class has started';
            clearInterval(timer);
            return;
        }

        var totalSeconds = Math.floor(diff / 1000);
        var days = Math.floor(totalSeconds / 86400);
        var hours = Math.floor((totalSeconds % 86400) / 3600);
        var minutes = Math.floor((totalSeconds % 3600) / 60);

        console.log('Target:', new Date(target).toISOString());
        console.log('Current:', new Date().toISOString());
        console.log('Target local:', new Date(target).toString());
        console.log('Current local:', new Date().toString());
        console.log('Countdown:', new Date(target - Date.now()).toISOString());

        var seconds = totalSeconds % 60;

        el.textContent =
            (days > 0 ? days + 'd ' : '') +
            hours + 'h ' +
            minutes + 'm ' +
            seconds + 's';
    }

    tick();
    var timer = setInterval(tick, 1000);
})();
</script>
@endsection
