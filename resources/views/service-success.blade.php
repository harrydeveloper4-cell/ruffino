@extends('layouts.app')

@section('content')


<section class="section-padding bg-page-inner d-flex align-items-center" style="min-height: 80vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-7">
                    <div class="p-5 bg-white rounded-5 shadow-sm border border-light text-center service-success-box">
                        <div class="service-success-icon-wrap">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <h2 class="fw-bold mb-3 text-dark">Service request created</h2>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 520px; font-size:0.95rem; line-height:1.65;">
                            A structured job ticket is ready for matching. Next, dispatch logic evaluates certified workers by distance, skills, and availability.
                        </p>

                        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold" style="font-size:0.9rem;">Back Home</a>
                            <a href="{{ route('services') }}" class="btn btn-primary-custom px-4 py-2">Open Dispatch Panel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection