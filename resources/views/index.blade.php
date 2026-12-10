@extends('layouts.app')

@section('content')

    <!-- MAIN CONTENT -->
    <main>
        <!-- HERO SECTION (Realistic Blue Water Background Effect) -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center g-5">
                    <!-- Left Hero Content (Verbatim to image_704148.jpg) -->
                    <div class="col-lg-7">
                        <div class="hero-badge">
                            CERTIFIED BY POOL & HOT TUB ALLIANCE
                        </div>
                        <h1 class="hero-title">
                            Certified CPO classes, <span class="text-gradient">commercial pool expertise</span>, and service operations in one premium portal.
                        </h1>
                        <p class="hero-subtitle">
                            Ruffino's School of Pool specializes in commercial-size pool and equipment knowledge, covering chemical balancing, filtration, sanitation, water reclamation, automation, UV, and bio shield systems for pools ranging from roughly 25K to 450K gallons and beyond.
                        </p>

                        <div class="hero-buttons d-flex align-items-center gap-3 flex-wrap">
                            <a href="{{ route('classes') }}" class="btn btn-primary-custom px-4 py-2">Book CPO Class</a>
                            <a href="{{ route('services') }}" class="btn btn-outline-custom px-4 py-2">Request Pool Service</a>
                            <a href="{{ route('about') }}" class="btn btn-link-custom">Meet Mariano <i class="bi bi-arrow-right"></i></a>
                        </div>

                        <!-- 3 Stat Cards Row (Matching image_704148.jpg) -->
                        <div class="row g-3 mt-4 pt-2">
                            <div class="col-sm-4">
                                <div class="stat-card">
                                    <div class="stat-icon-wrap">
                                        <i class="bi bi-water"></i>
                                    </div>
                                    <div>
                                        <span class="stat-label">POOL RANGE</span>
                                        <div class="stat-value">25K to 450K+</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="stat-card">
                                    <div class="stat-icon-wrap">
                                        <i class="bi bi-mortarboard"></i>
                                    </div>
                                    <div>
                                        <span class="stat-label">CLASS FORMAT</span>
                                        <div class="stat-value">Virtual + blended</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="stat-card">
                                    <div class="stat-icon-wrap">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <div>
                                        <span class="stat-label">CERTIFICATION</span>
                                        <div class="stat-value">5 years</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Interactive Portal Preview Card (Verbatim to image_704148.jpg) -->
                    <div class="col-lg-5">
                        <div class="portal-card">
                            <div class="portal-badge-wrap">
                                <span class="portal-meta-tag">INTERACTIVE CLASS PORTAL PREVIEW</span>
                                <span class="portal-pill-badge">PORTAL DEMO</span>
                            </div>

                            <h3 class="portal-title">Live online classroom, booking, and operations hub</h3>

                            <div class="row g-3">
                                <!-- Experience Features List -->
                                <div class="col-6">
                                    <div class="portal-feature-item">
                                        <div class="feature-item-header">
                                            <i class="bi bi-camera-video"></i>
                                            <span>Video class experience</span>
                                        </div>
                                    </div>
                                    <div class="portal-sub-capsule">
                                        Mandatory camera and mic permissions
                                    </div>
                                    <div class="portal-sub-capsule">
                                        Screen share controls for instructor
                                    </div>
                                    <div class="portal-sub-capsule">
                                        Raise hand and moderated chat
                                    </div>
                                    <div class="portal-sub-capsule">
                                        Full-day recording archive
                                    </div>
                                </div>

                                <!-- Class Booking Card -->
                                <div class="col-6">
                                    <div class="portal-booking-box" id="book-class">
                                        <div class="d-flex align-items-center gap-2 mb-2 text-white-50 small">
                                            <i class="bi bi-calendar-check"></i>
                                            <span style="font-size:0.75rem; font-weight:600;">Class booking card</span>
                                        </div>
                                        @if($nextClass)
                                        <div class="booking-notice">NEXT AVAILABLE CLASS</div>
                                        <div class="booking-date">{{ date('M d', strtotime($nextClass->date)) }} - Online</div>
                                        <div class="booking-time">{{ date('g:i a', strtotime($nextClass->start_time)) }} to {{ date('g:i a', strtotime($nextClass->end_time)) }} • {{ $nextClass->available_seats }} seats left</div>
                                        <a href="{{ route('classes') }}" class="btn btn-reserve w-100 text-center text-decoration-none">Reserve Seat</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CPO PROGRAM SECTION (8 Outcome Cards) -->
        <section class="section-padding" id="classes">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">CPO PROGRAM</span>
                    <h2 class="section-title">A premium front end built around the real course outcomes on the current site</h2>
                    <p class="section-desc">
                        The live website explains that students learn risk reduction, water balance, regulatory guidelines, troubleshooting, chemical testing, record keeping, chemical feed management, and automation technology. This frontend reorganizes that information into a cleaner, richer conversion path.
                    </p>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Reduce risks in and around the water</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Prevent drowning, recreational water illness, suction entrapment, electrocutions, chemical hazards, and slips and falls.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Address regulatory guidelines</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Maintain disinfection and water balance</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Manage water problems and troubleshooting</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Perform chemical testing and record keeping</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Manage chemical feed</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="outcome-card">
                            <div class="outcome-icon"><i class="bi bi-plus-circle"></i></div>
                            <p class="outcome-text">Utilize automation and technology</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- VIDEO PORTAL FEATURES SECTION -->
        <section class="section-padding" id="portal">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">VIDEO PORTAL FEATURES</span>
                    <h2 class="section-title">The online classroom is no longer hidden behind a button</h2>
                    <p class="section-desc">
                        The portal now visibly sells the online learning experience by showing what students actually get inside the class environment.
                    </p>
                </div>

                <div class="row g-4 align-items-stretch mt-2">
                    <!-- Left Visual Card -->
                    <div class="col-lg-6">
                        <div class="portal-stream-frame">
                            <div class="stream-glass-overlay">
                                <div class="stream-glass-pill">
                                    <span class="pill-dot red"></span>
                                    <div>
                                        <div class="pill-title">Camera controls</div>
                                        <div class="pill-detail">Mandatory projector/cam checks, active speaking indicators, and participation visibility.</div>
                                    </div>
                                </div>
                                <div class="stream-glass-pill">
                                    <span class="pill-dot blue"></span>
                                    <div>
                                        <div class="pill-title">Screen share</div>
                                        <div class="pill-detail">Instructor field presentation flow with slides, diagrams, and field examples.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Stack of 6 Cards -->
                    <div class="col-lg-6 d-flex flex-column justify-content-between gap-3">
                        <div class="portal-list-item">
                            <i class="bi bi-camera-video text-primary"></i>
                            <span>Mandatory camera and mic permissions</span>
                        </div>
                        <div class="portal-list-item">
                            <i class="bi bi-display text-primary"></i>
                            <span>Screen share controls for instructor</span>
                        </div>
                        <div class="portal-list-item">
                            <i class="bi bi-chat-dots text-primary"></i>
                            <span>Raise hand and moderated chat</span>
                        </div>
                        <div class="portal-list-item">
                            <i class="bi bi-clock-history text-primary"></i>
                            <span>Full-day recording archive</span>
                        </div>
                        <div class="portal-list-item">
                            <i class="bi bi-people text-primary"></i>
                            <span>Participant count and seat lock</span>
                        </div>
                        <div class="portal-list-item">
                            <i class="bi bi-person-check text-primary"></i>
                            <span>Live attendance, late join flag, and active log</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BRAND PROOF / BEFORE & AFTER + 4 CATEGORIES -->
        <section class="section-padding" id="services">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">BRAND PROOF</span>
                    <h2 class="section-title">High-end pool visuals and stronger before-and-after storytelling</h2>
                    <p class="section-desc">
                        The homepage uses richer media treatment and clearer service storytelling so the maintenance side feels more premium and credible.
                    </p>
                </div>

                <!-- Before & After Comparison Cards -->
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="comparison-card">
                            <div class="comparison-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1000&q=80" alt="Before Maintenance" class="img-fluid comparison-img">
                            </div>
                            <div class="comparison-body">
                                <h4 class="comparison-title">Before Maintenance</h4>
                                <p class="comparison-text">A dramatic visual frame showing the lifestyle value and maintenance expectation around a commercial or luxury pool.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="comparison-card">
                            <div class="comparison-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1000&q=80" alt="After Ruffino Maintenance" class="img-fluid comparison-img">
                            </div>
                            <div class="comparison-body">
                                <h4 class="comparison-title">After Ruffino's Maintenance</h4>
                                <p class="comparison-text">Deeper water clarity, stronger presentation, better equipment confidence, and a more premium service impression.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 Quick Category Cards -->
                <div class="row g-4 mt-4" id="shop">
                    <div class="col-sm-6 col-lg-3">
                        <div class="quick-service-card">
                            <div class="service-icon"><i class="bi bi-mortarboard"></i></div>
                            <h5 class="service-title">Online CPO Classes</h5>
                            <p class="service-desc">Daily style availability, seat limits, reminders, video classroom tools, and recording access.</p>
                            <a href="{{ route('classes') }}" class="service-link">Open flow <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="quick-service-card">
                            <div class="service-icon"><i class="bi bi-geo-alt"></i></div>
                            <h5 class="service-title">Onsite Training</h5>
                            <p class="service-desc">Two-day or blended schedules, venue management, attendance, and class administration.</p>
                            <a href="{{ route('classes') }}" class="service-link">Open flow <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="quick-service-card">
                            <div class="service-icon"><i class="bi bi-tools"></i></div>
                            <h5 class="service-title">Pool Services</h5>
                            <p class="service-desc">Consulting, repairs, manufacturer style support, and maintenance requests.</p>
                            <a href="{{ route('services') }}" class="service-link">Open flow <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="quick-service-card">
                            <div class="service-icon"><i class="bi bi-cart3"></i></div>
                            <h5 class="service-title">Equipment Shop</h5>
                            <p class="service-desc">Products, lab or add-ons, chemical, and service address collection.</p>
                            <a href="{{ route('shop') }}" class="service-link">Open flow <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONIALS SECTION -->
        <section class="section-padding bg-testimonials" id="about">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">TESTIMONIALS</span>
                    <h2 class="section-title">Real course feedback now styled as a stronger trust section</h2>
                    <p class="section-desc">
                        The current site already carries student feedback from Nevada and California. This portal upgrades that into cleaner testimonial cards and structured trust content.
                    </p>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <h4 class="testimonial-quote-title">Very informative.</h4>
                            <p class="testimonial-feedback">Instructor feedback: Knowledgeable good instructor.</p>
                            <div class="testimonial-author">
                                <span class="author-name">Danny Pattipas</span>
                                <span class="author-location">Reno, Nevada</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <h4 class="testimonial-quote-title">Taught me how water is affected.</h4>
                            <p class="testimonial-feedback">Instructor feedback: Everything.</p>
                            <div class="testimonial-author">
                                <span class="author-name">Dave</span>
                                <span class="author-location">Sparks, Nevada</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <h4 class="testimonial-quote-title">The presentation graphics.</h4>
                            <p class="testimonial-feedback">Instructor feedback: Well informed.</p>
                            <div class="testimonial-author">
                                <span class="author-name">Jose Ortega</span>
                                <span class="author-location">Sparks, Nevada</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <h4 class="testimonial-quote-title">The in-depth explanation.</h4>
                            <p class="testimonial-feedback">Instructor feedback: Very informative and professional.</p>
                            <div class="testimonial-author">
                                <span class="author-name">Lyle Shine</span>
                                <span class="author-location">Reno, Nevada</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection