@extends('layouts.app')

@section('content')
<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-1" style="color:var(--primary-navy);">{{ $class->title }}</h4>
                <p class="small text-secondary mb-0">
                    Instructor: <strong>{{ $class->instructor->name ?? 'Assigned Instructor' }}</strong>
                    @if($class->date) | {{ $class->date->format('d M Y') }} @endif
                    @if($class->start_time) ({{ date('h:i A', strtotime($class->start_time)) }}) @endif
                </p>
            </div>
            <a href="{{ $isInstructor ? route('instructor.dashboard') : route('student.dashboard') }}"
               class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                Leave Room
            </a>
        </div>

        <div class="bg-white rounded-4 shadow-sm border overflow-hidden">
            <div id="jitsi-container" style="width: 100%; height: 650px;"></div>
        </div>
    </div>
</section>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const api = new JitsiMeetExternalAPI('meet.jit.si', {
            roomName: @json($class->jitsi_room),
            width: '100%',
            height: 650,
            parentNode: document.querySelector('#jitsi-container'),
            userInfo: {
                displayName: @json($user->name . ($isInstructor ? ' (Instructor)' : '')),
                email: @json($user->email),
            },
            configOverwrite: {
                prejoinPageEnabled: false,
            },
        });
    });
</script>
@endsection