@extends('layouts.app')

@section('content')

    <section class="section-padding bg-page-inner d-flex align-items-center" style="min-height: 80vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-7">
                    <div class="p-5 bg-white rounded-5 shadow-sm border border-light text-center">
                        <div class="order-success-icon-wrap">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h2 class="fw-bold mb-3 text-dark">Order created successfully</h2>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 520px; font-size:0.95rem; line-height:1.65;">
                            Your product order is in. Because labor was attached, the next stop is a service job ticket and technician-matching workflow.
                        </p>

                        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('shop') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold" style="font-size:0.9rem;">Back to Shop</a>
                            <a href="{{ route('classes') }}" class="btn btn-primary-custom px-4 py-2">View Admin Queue</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection