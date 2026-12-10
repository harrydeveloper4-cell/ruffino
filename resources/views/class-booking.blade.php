@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Confirm Booking</h1>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <!-- Left: Class Summary -->
            <div class="col-lg-5">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h4 class="fw-bold mb-3" style="color:var(--primary-navy); font-size:1.15rem;">Class details</h4>

                    <h5 class="fw-bold m-0 mb-2" style="color:var(--primary-navy);">{{ $class->title }}</h5>

                    <span class="badge {{ $class->type == 'online' ? 'bg-info-subtle text-info-emphasis border-info-subtle' : 'bg-primary-subtle text-primary-emphasis border-primary-subtle' }} border px-3 py-2 rounded-pill fw-bold mb-3" style="font-size:0.75rem;">
                        {{ ucfirst($class->type) }}
                    </span>

                    <ul class="list-unstyled small text-secondary mb-4">
                        <li class="mb-2">
                            <i class="bi bi-calendar-event me-2"></i>
                            {{ $class->date ? $class->date->format('d M Y') : 'Date to be announced' }}
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock me-2"></i>
                            {{ $class->start_time ? date('h:i A', strtotime($class->start_time)) : '—' }}
                            to
                            {{ $class->end_time ? date('h:i A', strtotime($class->end_time)) : '—' }}
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-people me-2"></i>
                            {{ $class->available_seats }} seats left
                        </li>
                    </ul>

                    @if($class->description)
                        <p class="text-secondary small mb-4">{{ $class->description }}</p>
                    @endif

                    <div class="d-flex justify-content-between align-items-center border-top border-light pt-3">
                        <span class="text-secondary small fw-bold">Amount payable</span>
                        <span class="fw-bold" style="color:var(--primary-navy); font-size:1.25rem;">${{ number_format((float) $class->price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Right: Payment Form -->
            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-light h-100">
                    <h4 class="fw-bold mb-1" style="color:var(--primary-navy); font-size:1.15rem;">Payment preferences</h4>
                    <p class="text-secondary small mb-4">Choose how we should contact you and which gateway you want to pay with.</p>

                    @if($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('student.submit-class-booking') }}">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $encryptedId }}">

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark d-block">Preferred contact</label>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="preferred_contact" id="contact-phone" value="phone"
                                       {{ old('preferred_contact', 'phone') === 'phone' ? 'checked' : '' }}>
                                <label class="form-check-label" for="contact-phone">
                                    Phone
                                    @if(auth()->user()?->phone)
                                        <span class="text-secondary small">({{ auth()->user()->phone }})</span>
                                    @endif
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="preferred_contact" id="contact-email" value="email"
                                       {{ old('preferred_contact') === 'email' ? 'checked' : '' }}>
                                <label class="form-check-label" for="contact-email">
                                    Email
                                    <span class="text-secondary small">({{ auth()->user()?->email }})</span>
                                </label>
                            </div>
                        </div>

                        @if(($credits ?? 0) >= 1)
                            <div class="alert alert-success rounded-4">
                                <i class="bi bi-wallet2 me-2"></i>
                                You have <strong>{{ $credits }}</strong> class credit(s). <strong>1 credit</strong> will be applied automatically for this booking — no payment is required.
                            </div>
                        @else
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark d-block">Payment method</label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="merchant_type" id="merchant-stripe" value="stripe"
                                           {{ old('merchant_type', 'stripe') === 'stripe' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="merchant-stripe">Stripe</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="merchant_type" id="merchant-paypal" value="paypal"
                                           {{ old('merchant_type') === 'paypal' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="merchant-paypal">PayPal</label>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">
                                {{ ($credits ?? 0) >= 1 ? 'Confirm Booking with 1 Credit' : 'Proceed to Payment' }}
                            </button>
                            <a href="{{ route('classes') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Cancel</a>
                        </div>

                        <p class="text-secondary small mt-3 mb-0">
                            @if(($credits ?? 0) >= 1)
                                One class credit will be deducted immediately and your seat will be confirmed.
                            @else
                                You will be redirected to the selected gateway to complete the payment securely.
                            @endif
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
