@extends('layouts.app')

@section('content')
<section class="section-padding bg-page-inner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    @if(session('error'))
                        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(empty($cart))
                        <div class="p-5 bg-white rounded-4 shadow-sm border border-light text-center">
                            <h3 class="fw-bold mb-2 text-dark">Your cart is empty</h3>
                            <p class="text-secondary mb-4">Add a product to the cart before checking out.</p>
                            <a href="{{ route('shop') }}" class="btn btn-primary-custom px-4 py-2">Go to Shop</a>
                        </div>
                    @else
                        @php
                            $totalAmount = 0;
                            $labourTotal = 0;
                            foreach ($cart as $item) {
                                $qty = (int) $item['quantity'];
                                $totalAmount += (float) $item['price'] * $qty;
                                $itemLabour = (isset($item['labour_charges']) && $item['labour_charges'] !== '' && $item['labour_charges'] !== null)
                                    ? (float) $item['labour_charges']
                                    : 0;
                                $labourTotal += $itemLabour * $qty;
                            }
                            $grandTotal = $totalAmount + $labourTotal;
                        @endphp

                        <div class="row g-4">
                            <!-- Left: Customer details + payment gateway -->
                            <div class="col-lg-7">
                                <form action="{{ route('checkout.store') }}" method="POST" class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-light h-100">
                                    @csrf

                                    <h3 class="fw-bold mb-1 text-dark">Checkout with service details</h3>
                                    <p class="text-secondary small mb-4">
                                        Service address fields are collected because labour or maintenance work may be included in this order.
                                    </p>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Full name</label>
                                            <input type="text" name="name" class="form-control rounded-pill px-3 py-2"
                                                   value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Client name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Email</label>
                                            <input type="email" name="email" class="form-control rounded-pill px-3 py-2"
                                                   value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="client@email.com" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Phone number</label>
                                        <input type="text" name="phone" class="form-control rounded-pill px-3 py-2"
                                               value="{{ old('phone') }}" placeholder="+1 234 567 890" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small fw-bold">Service / delivery address</label>
                                        <textarea name="address" class="form-control rounded-4 p-3" rows="3"
                                                  placeholder="Street address, city, gate code, install notes..." required>{{ old('address') }}</textarea>
                                    </div>

                                    <label class="form-label small fw-bold">Payment method</label>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <div class="payment-option p-3 rounded-4 border h-100">
                                                <div class="form-check m-0">
                                                    <input class="form-check-input" type="radio" name="merchant_type" id="gatewayStripe"
                                                           value="stripe" @checked(old('merchant_type', 'stripe') === 'stripe') required>
                                                    <label class="form-check-label fw-bold text-dark" for="gatewayStripe">
                                                        <i class="bi bi-credit-card-2-front me-1"></i> Pay with Stripe
                                                    </label>
                                                    <small class="text-secondary d-block mt-1" style="font-size:0.8rem;">Card payment via secure Stripe checkout.</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-option p-3 rounded-4 border h-100">
                                                <div class="form-check m-0">
                                                    <input class="form-check-input" type="radio" name="merchant_type" id="gatewayPaypal"
                                                           value="paypal" @checked(old('merchant_type') === 'paypal')>
                                                    <label class="form-check-label fw-bold text-dark" for="gatewayPaypal">
                                                        <i class="bi bi-paypal me-1"></i> Pay with PayPal
                                                    </label>
                                                    <small class="text-secondary d-block mt-1" style="font-size:0.8rem;">Pay using your PayPal balance or linked account.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary-custom px-5 py-2">Place Order</button>
                                </form>
                            </div>

                            <!-- Right: Order summary -->
                            <div class="col-lg-5">
                                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <h4 class="fw-bold mb-1 text-dark">Order Summary</h4>
                                        <div class="text-primary fw-semibold small mb-4">{{ count($cart) }} item(s) in cart</div>

                                        @foreach($cart as $item)
                                            @php
                                                $qty = (int) $item['quantity'];
                                                $itemLabour = (isset($item['labour_charges']) && $item['labour_charges'] !== '' && $item['labour_charges'] !== null)
                                                    ? (float) $item['labour_charges']
                                                    : 0;
                                            @endphp
                                            <div class="d-flex justify-content-between align-items-start pb-2 mb-2 border-bottom border-light">
                                                <div class="pe-3">
                                                    <div class="fw-semibold text-dark">{{ $item['title'] }}</div>
                                                    <small class="text-secondary">Qty: {{ $qty }} &times; ${{ number_format((float) $item['price'], 2) }}</small>
                                                    @if($itemLabour > 0)
                                                        <small class="text-success d-block fw-semibold">
                                                            <i class="bi bi-wrench-adjustable me-1"></i>Labour: ${{ number_format($itemLabour, 2) }}
                                                        </small>
                                                    @endif
                                                </div>
                                                <div class="fw-bold text-dark text-nowrap">
                                                    ${{ number_format(((float) $item['price'] + $itemLabour) * $qty, 2) }}
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="text-secondary fw-semibold">Product subtotal</span>
                                            <span class="fw-bold text-dark">${{ number_format($totalAmount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-secondary fw-semibold">Labour charges</span>
                                            <span class="fw-bold text-dark">${{ number_format($labourTotal, 2) }}</span>
                                        </div>
                                        <div class="p-4 rounded-4 bg-light border border-light mb-4">
                                            <p class="text-secondary small m-0" style="line-height:1.6;">
                                                If labour is enabled, the system creates a service ticket and sends it into the technician matching queue after payment is captured.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="pt-3 border-top border-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-secondary fw-semibold">Total Amount</span>
                                            <span class="fw-bold fs-4 text-dark">${{ number_format($grandTotal, 2) }}</span>
                                        </div>
                                        <small class="text-muted d-block mt-1"><i class="bi bi-shield-check text-success me-1"></i> Secure PHTA Certified Dispatch</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('cart') }}" class="text-secondary text-decoration-none small fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> Back to Cart
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
