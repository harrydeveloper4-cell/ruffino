@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Specialization</h1>
            </div>
        </div>
    </div>
</section>


    <section class="section-padding bg-page-inner">
        <div class="container">
            <!-- Header matching Image 16 -->
            <div class="section-header">
                <span class="section-tag">SPECIALIZATION</span>
                <h1 class="section-title">Built around commercial pool knowledge, safety, and system troubleshooting</h1>
                <p class="section-desc">
                    The homepage states Ruffino's specializes in commercial pool and equipment knowledge including water treatment, filtration, sanitation, automation, UV, and bioshield systems. This page converts that into a structured specialization hub.
                </p>
            </div>

            <!-- 6 Specialization Cards with Check Circle matching Image 16 -->
            <div class="row g-4 mt-2">
                @foreach($specializations as $item)
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            {{ $item->title }}
                        </h5>
                    </div>
                </div>
                @endforeach
<!-- 
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            Filtration, sanitation, and water reclamation
                        </h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            Automation systems, UV, and bioshield support
                        </h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            Troubleshooting and equipment diagnostics
                        </h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            Program maintenance and warranty pathways
                        </h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between spec-box">
                        <div class="mb-3 text-info" style="color:var(--pool-blue) !important; font-size:1.4rem;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="color:var(--primary-navy); font-size:1rem; line-height:1.45;">
                            Commercial pool operations and record keeping
                        </h5>
                    </div>
                </div>
            </div> -->

        </div>
    </section>


    
@endsection