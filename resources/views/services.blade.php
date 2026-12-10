@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Services</h1>
            </div>
        </div>
    </div>
</section>

    <section class="section-padding bg-page-inner">
        <div class="container">
            <!-- Header matching Image 15 -->
            <div class="section-header">
                <span class="section-tag">SERVICES</span>
                <h1 class="section-title">The service section now works like a full sales engine, not just a text list</h1>
                <p class="section-desc">
                    The live site currently lists consulting services, sales and service, Reno Pool Medic, and factory-service-trained technicians in selected markets. This version expands each into conversion-ready service cards and service-request flows.
                </p>
            </div>

            <!-- 4 Service Engine Cards Matching Image 15 -->
            <div class="row g-4 mt-2">
                <!-- Card 1 -->
                <div class="col-md-6" id="consulting">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between position-relative service-card-hover">
                        <div>
                            <div class="text-primary mb-3" style="font-size:1.5rem; color:var(--pool-blue) !important;">
                                <i class="bi bi-wrench-adjustable"></i>
                            </div>
                            <h3 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.35rem;">Consulting Services</h3>
                            <p class="text-secondary mb-4" style="font-size:0.92rem; line-height:1.6;">
                                On-site field demonstration, program maintenance guidance, warranty options, upgrades, and cost-efficient solutions.
                            </p>
                        </div>
                        <div>
                            <button class="btn btn-outline-custom w-auto px-4" onclick="openRequestModal('Consulting Services')">Request This Service</button>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6" id="sales">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between position-relative service-card-hover">
                        <div>
                            <div class="text-primary mb-3" style="font-size:1.5rem; color:var(--pool-blue) !important;">
                                <i class="bi bi-wrench-adjustable"></i>
                            </div>
                            <h3 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.35rem;">Sales and Service</h3>
                            <p class="text-secondary mb-4" style="font-size:0.92rem; line-height:1.6;">
                                Repair support with factory-trained technicians in selected markets.
                            </p>
                        </div>
                        <div>
                            <button class="btn btn-outline-custom w-auto px-4" onclick="openRequestModal('Sales and Service')">Request This Service</button>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6" id="poolmedic">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between position-relative service-card-hover">
                        <div>
                            <div class="text-primary mb-3" style="font-size:1.5rem; color:var(--pool-blue) !important;">
                                <i class="bi bi-wrench-adjustable"></i>
                            </div>
                            <h3 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.35rem;">Reno Pool Medic</h3>
                            <p class="text-secondary mb-4" style="font-size:0.92rem; line-height:1.6;">
                                Independent contractor support operating alongside Ruffino's School of Pool service delivery.
                            </p>
                        </div>
                        <div>
                            <button class="btn btn-outline-custom w-auto px-4" onclick="openRequestModal('Reno Pool Medic')">Request This Service</button>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6" id="factory">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between position-relative service-card-hover">
                        <div>
                            <div class="text-primary mb-3" style="font-size:1.5rem; color:var(--pool-blue) !important;">
                                <i class="bi bi-wrench-adjustable"></i>
                            </div>
                            <h3 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.35rem;">Factory Service Technicians</h3>
                            <p class="text-secondary mb-4" style="font-size:0.92rem; line-height:1.6;">
                                Selected manufacturer warranty support and trained technicians in selected markets.
                            </p>
                        </div>
                        <div>
                            <button class="btn btn-outline-custom w-auto px-4" onclick="openRequestModal('Factory Service Technicians')">Request This Service</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interactive Request Modal Dialog (Bootstrap 5) -->
            <div class="modal fade" id="requestServiceModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="modalServiceTitle" style="color:var(--primary-navy);">Request Service</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form action="{{ route('submit-service-request') }}" method="POST">
                                @csrf
                                @if($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Selected Service</label>
                                    <input type="text" id="selectedServiceInput" name="selected_service" value="{{ old('selected_service') }}" class="form-control rounded-pill px-3" readonly required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col">
                                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control rounded-pill px-3" placeholder="First Name" maxlength="120" required>
                                    </div>
                                    <div class="col">
                                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control rounded-pill px-3" placeholder="Last Name" maxlength="120" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <input type="email" name="work_email" value="{{ old('work_email') }}" class="form-control rounded-pill px-3" placeholder="Work Email" maxlength="255" required>
                                </div>
                                <div class="mb-3">
                                    <input type="tel" name="phone_number" value="{{ old('phone_number') }}" class="form-control rounded-pill px-3" placeholder="Phone Number" maxlength="50" required>
                                </div>
                                <div class="mb-3">
                                    <textarea name="requirements" class="form-control rounded-4 p-3" rows="3" maxlength="10000" placeholder="Facility location &amp; requirements..." required>{{ old('requirements') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary-custom w-100 py-2">Submit Request</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <script>
            function openRequestModal(serviceName) {
                document.getElementById('modalServiceTitle').innerText = 'Request ' + serviceName;
                document.getElementById('selectedServiceInput').value = serviceName;
                var myModal = new bootstrap.Modal(document.getElementById('requestServiceModal'));
                myModal.show();
            }
            @if($errors->any())
                document.addEventListener('DOMContentLoaded', function() {
                    openRequestModal(@json(old('selected_service', 'Consulting Services')));
                });
            @endif
            </script>
        </div>
    </section>

    
@endsection