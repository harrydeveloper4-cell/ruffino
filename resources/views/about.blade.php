@extends('layouts.app')
@section('content')
<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">About Us</h1>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <!-- Header matching Client Screenshot -->
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-tag">ABOUT RUFFINO'S</span>
                <h1 class="section-title">Commercial CPO training anchored by real field experience</h1>
                <p class="section-desc mb-4">
                    The current site positions Mariano Ruffino as a seasoned Commercial CPO Instructor with over 15 years of experience in commercial pools. This page turns that short intro into a proper story-led about section.
                </p>

                <!-- Story Box Card -->
                <div class="p-4 bg-white rounded-4 shadow-sm border border-info border-opacity-25 mb-4">
                    <p class="mb-3 text-secondary" style="font-size:0.92rem; line-height:1.65;">
                        Welcome to Ruffino's School of Pool, a destination for commercial Certified Pool Operator training, practical pool operations knowledge, and field-grounded service support.
                    </p>
                    <p class="mb-3 text-secondary" style="font-size:0.92rem; line-height:1.65;">
                        Mariano Ruffino is presented as a seasoned commercial pool instructor focused on safer and more efficient pool and spa operations. The brand combines teaching, consulting, equipment understanding, and hands-on operating knowledge.
                    </p>
                    <p class="m-0 text-secondary" style="font-size:0.92rem; line-height:1.65;">
                        The deeper portal version expands this into a modern company profile with instructor credibility, course pathways, service reach, and stronger action points for both individuals and organizations.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a href="{{ route('classes') }}" class="btn btn-primary-custom">Explore Course Pathways</a>
                    <a href="{{ route('services') }}" class="btn btn-outline-custom">Consulting & Service Reach</a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="position-relative">
                    <!-- Main Graphic frame matching image 14 with premium pool visual & certification badges -->
                    <div class="rounded-5 overflow-hidden shadow-lg border border-3 border-white position-relative" style="height: 480px; background: url('https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(to top, rgba(7, 17, 53, 0.95), transparent);">
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">15+ YEARS FIELD EXPERIENCE</span>
                            <h4 class="text-white fw-bold m-0">Mariano Ruffino</h4>
                            <p class="text-white-50 small m-0">Commercial CPO Instructor • Certified by PHTA</p>
                        </div>
                    </div>

                    <!-- Floating Certification Pill Card -->
                    <div class="position-absolute top-0 end-0 translate-middle-y me-3 bg-white p-3 rounded-4 shadow-sm border border-light d-flex align-items-center gap-3" style="max-width: 280px;">
                        <div class="brand-pill-icon" style="width:40px; height:40px; background-color: var(--primary-navy);">
                            <i class="bi bi-award text-warning"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold d-block" style="font-size:0.65rem;">ACCREDITATION</small>
                            <span class="fw-bold text-dark" style="font-size:0.85rem;">PHTA & IACET Approved</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructor Credibility & Highlights Row -->
        <div class="row g-4 mt-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon-wrap"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <span class="stat-label">INDUSTRY LEGACY</span>
                        <div class="stat-value">Over 650K+ trained globally</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon-wrap"><i class="bi bi-building"></i></div>
                    <div>
                        <span class="stat-label">FACILITY SCALE</span>
                        <div class="stat-value">From 25K to 450K+ Gallons</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon-wrap"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <span class="stat-label">CERTIFICATION PERIOD</span>
                        <div class="stat-value">5-Year Official Credential</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
