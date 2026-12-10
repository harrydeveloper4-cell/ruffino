@extends('layouts.app')

@section('content')


<!-- INNER PAGE BANNER WITH WATER BACKGROUND -->
    <section class="about-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-10">
                    <h1 class="about-banner-title">Request Pool Service</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- REQUEST SERVICE MAIN SECTION -->
    <section class="section-padding bg-page-inner">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <!-- Left Form Card -->
                <div class="col-lg-6">
                    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="fw-bold mb-1 text-dark" style="color:var(--primary-navy);">Request pool service</h3>
                            <p class="text-secondary small mb-4">
                                For maintenance, equipment replacement, installation, or repair work.
                            </p>

                            <form onsubmit="event.preventDefault(); window.location.href='{{ route('service-success') }}';">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark">Service type</label>
                                    <select class="form-select rounded-4 px-3 py-2 border-light-subtle shadow-none">
                                        <option selected>Maintenance</option>
                                        <option>Equipment Replacement</option>
                                        <option>Installation & Diagnostics</option>
                                        <option>Commercial Repair Work</option>
                                        <option>PHTA Facility Inspection</option>
                                    </select>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Name</label>
                                        <input type="text" class="form-control rounded-4 px-3 py-2 border-light-subtle shadow-none" placeholder="Client name" value="Client name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Phone</label>
                                        <input type="tel" class="form-control rounded-4 px-3 py-2 border-light-subtle shadow-none" placeholder="(555) 000-1122" value="(555) 000-1122" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark">Service address</label>
                                    <input type="text" class="form-control rounded-4 px-3 py-2 border-light-subtle shadow-none" placeholder="789 Aqua Ridge Dr" value="789 Aqua Ridge Dr" required>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Preferred date</label>
                                        <input type="text" class="form-control rounded-4 px-3 py-2 border-light-subtle shadow-none" value="04/14/2026" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark">Preferred time window</label>
                                        <select class="form-select rounded-4 px-3 py-2 border-light-subtle shadow-none">
                                            <option selected>Select a time</option>
                                            <option>Morning (8:00 AM - 12:00 PM)</option>
                                            <option>Afternoon (1:00 PM - 5:00 PM)</option>
                                            <option>Flexible / Any Time</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-dark">Describe the issue</label>
                                    <textarea class="form-control rounded-4 p-3 border-light-subtle shadow-none" rows="4" placeholder="Explain what needs attention, replacement, or inspection."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary-custom px-4 py-2">Submit Request</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Service Engine Card -->
                <div class="col-lg-6">
                    <div class="p-4 p-md-5 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between service-engine-blue-card">
                        <div>
                            <span class="service-engine-tag">SERVICE ENGINE</span>
                            <h2 class="service-engine-heading mb-3">
                                From customer request to local technician matching
                            </h2>
                            <p class="service-engine-desc mb-4">
                                This screen starts the dispatch chain by collecting structured job information, address data, and scheduling preferences.
                            </p>

                            <!-- 5 Process Step Capsules -->
                            <div class="d-flex flex-column gap-3">
                                <div class="service-step-capsule">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="step-dot">1</div>
                                        <span>Service request captured</span>
                                    </div>
                                    <i class="bi bi-check-circle-fill text-info opacity-75"></i>
                                </div>

                                <div class="service-step-capsule">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="step-dot">2</div>
                                        <span>Job ticket created</span>
                                    </div>
                                    <i class="bi bi-ticket-perforated-fill text-info opacity-75"></i>
                                </div>

                                <div class="service-step-capsule">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="step-dot">3</div>
                                        <span>Location and skill filters applied</span>
                                    </div>
                                    <i class="bi bi-geo-alt-fill text-info opacity-75"></i>
                                </div>

                                <div class="service-step-capsule">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="step-dot">4</div>
                                        <span>Nearest approved technician ranked</span>
                                    </div>
                                    <i class="bi bi-person-check-fill text-info opacity-75"></i>
                                </div>

                                <div class="service-step-capsule">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="step-dot">5</div>
                                        <span>Admin oversight available</span>
                                    </div>
                                    <i class="bi bi-shield-check text-info opacity-75"></i>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between text-white-50 small">
                            <span><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Live Automated Dispatch</span>
                            <span>Average match: &lt; 15 mins</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection