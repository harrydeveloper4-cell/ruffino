@extends('layouts.app')

@section('content')
    <section class="section-padding bg-page-inner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cart-main-box">
                        
                        <!-- Success/Error Messages -->
                        @if(session('success'))
                            <div class="alert alert-success mb-4">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                        @endif

                        <div class="row g-5">
                            <!-- Left: Cart Items & Labor Info -->
                            <div class="col-lg-7">
                                <span class="section-tag">CART</span>
                                <h2 class="section-title mb-2">Review product and labor options</h2>
                                <p class="section-desc mb-4">
                                    This cart keeps a clean balance between retail checkout.
                                </p>

                                @if(!empty($cart) && count($cart) > 0)
                                    @php $totalAmount = 0; $labourTotal = 0; @endphp

                                    @foreach($cart as $cartKey => $item)
                                        @php 
                                            $itemTotal = $item['price'] * $item['quantity'];
                                            $totalAmount += $itemTotal;
                                            $itemLabour = (isset($item['labour_charges']) && $item['labour_charges'] !== '' && $item['labour_charges'] !== null) ? (float) $item['labour_charges'] : 0;
                                            $labourTotal += $itemLabour * $item['quantity'];
                                            $availableLabour = $item['available_labour_charges'] ?? null;
                                            $labourOffered = ($availableLabour !== null && $availableLabour !== '');
                                        @endphp

                                        <!-- Product Item Card -->
                                        <div class="cart-item-row d-flex align-items-center justify-content-between p-3 mb-3 border rounded bg-white">
                                            <div class="d-flex align-items-center gap-3">
                                                @if(!empty($item['image']))
                                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                                @endif
                                                <div>
                                                    <h5 class="fw-bold m-0 text-dark">{{ $item['title'] }}</h5>

                                                    <form action="{{ route('cart.update') }}" method="POST" class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $cartKey }}">

                                                        <div class="d-flex align-items-center gap-1">
                                                            <span class="text-muted small">Qty</span>
                                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm" style="width: 60px;">
                                                        </div>

                                                        <div class="form-check m-0">
                                                            <input type="hidden" name="has_labor" value="0">
                                                            <input class="form-check-input" type="checkbox" name="has_labor" value="1"
                                                                   id="labour-{{ $cartKey }}" @checked($itemLabour > 0)
                                                                   @disabled(!$labourOffered)
                                                                   style="cursor: {{ $labourOffered ? 'pointer' : 'not-allowed' }};">
                                                            <label class="form-check-label small fw-semibold" for="labour-{{ $cartKey }}" style="cursor: {{ $labourOffered ? 'pointer' : 'not-allowed' }};">
                                                                Labour
                                                                @if($labourOffered)
                                                                    (+${{ number_format((float) $availableLabour, 2) }})
                                                                @else
                                                                    <span class="text-muted fw-normal">unavailable</span>
                                                                @endif
                                                            </label>
                                                        </div>

                                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" title="Update Item">
                                                            <i class="bi bi-arrow-repeat"></i> Update
                                                        </button>
                                                    </form>

                                                    <small class="text-muted d-block mt-2">Price: ${{ number_format($item['price'], 2) }}</small>
                                                    @if($itemLabour > 0)
                                                        <small class="text-success d-block fw-semibold mt-1">
                                                            <i class="bi bi-wrench-adjustable me-1"></i>Labour charges: ${{ number_format($itemLabour, 2) }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold fs-5 text-dark">${{ number_format($itemTotal + ($itemLabour * $item['quantity']), 2) }}</div>
                                                <!-- Remove Form Button -->
                                                <form action="{{ route('cart.remove') }}" method="POST" class="mt-1">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $cartKey }}">
                                                    <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent" style="font-size: 0.85rem;">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Green Labor Callout Card (Conditional) -->
                                        @if(isset($item['has_labor']) && $item['has_labor'])
                                            <div class="cart-labor-card p-3 mb-4 rounded border-success bg-light text-success border">
                                                <div class="d-flex align-items-center gap-2 mb-1 fw-bold">
                                                    <i class="bi bi-wrench-adjustable"></i> Labor attached for "{{ $item['title'] }}"
                                                    @if($itemLabour > 0)
                                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">${{ number_format($itemLabour, 2) }}</span>
                                                    @endif
                                                </div>
                                                <small class="d-block text-secondary" style="font-size:0.85rem; line-height:1.5;">
                                                    Checkout will collect service location and preferred scheduling before final payment.
                                                </small>
                                            </div>
                                        @endif
                                    @endforeach

                                @else
                                    <div class="text-center py-5">
                                        <p class="text-muted fs-5">Your cart is empty.</p>
                                        <a href="{{ route('shop') }}" class="btn btn-primary-custom px-4 py-2 mt-2">Go to Shop</a>
                                    </div>
                                @endif
                            </div>

                            <!-- Right: Order Summary -->
                            <div class="col-lg-5">
                                <div class="cart-summary-box p-4 border rounded bg-white shadow-sm">
                                    <h4 class="fw-bold mb-4 text-dark">Summary</h4>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-secondary fw-semibold">Product subtotal</span>
                                        <span class="fw-bold text-dark fs-5">
                                            ${{ isset($totalAmount) ? number_format($totalAmount, 2) : '0.00' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-secondary fw-semibold">Labour charges</span>
                                        <span class="fw-bold text-dark fs-5">
                                            ${{ isset($labourTotal) ? number_format($labourTotal, 2) : '0.00' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pb-4 mb-4 border-bottom">
                                        <span class="text-secondary fw-semibold">Grand total</span>
                                        <span class="fw-bold text-dark fs-5">
                                            ${{ number_format((isset($totalAmount) ? $totalAmount : 0) + (isset($labourTotal) ? $labourTotal : 0), 2) }}
                                        </span>
                                    </div>

                                    @if(!empty($cart) && count($cart) > 0)
                                        <!-- Proceed to the checkout page where customer details and the payment gateway are selected -->
                                        <a href="{{ route('checkout') }}" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold fs-6 mt-2">
                                            Proceed to Checkout
                                        </a>
                                    @endif

                                    <div class="text-center mt-3">
                                        <a href="{{ route('shop') }}" class="text-secondary text-decoration-none small fw-semibold">
                                            <i class="bi bi-arrow-left me-1"></i> Continue Shopping
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection