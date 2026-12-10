@extends('layouts.app')

@section('content')

    <section class="about-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-10">
                    <h1 class="about-banner-title">Shop Detail</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-page-inner">
        <div class="container">
            <div class="row g-5 align-items-start">
                
                <!-- Left: Dynamic Image Slider with Thumbnails -->
                <div class="col-lg-6">
                    <div class="product-slider-frame">
                        <div class="row g-3">
                            <!-- Thumbnails Column -->
                            <div class="col-3">
                                <div class="thumb-strip">
                                    <!-- Main Image Thumbnail -->
                                    <div class="thumb-item active" onclick="changeSlide('{{ asset('storage/' . $product->image) }}', this)">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                                    </div>

                                    <!-- Extra MultiImages Thumbnails -->
                                    @foreach ($product->images as $multiImage)
                                        <div class="thumb-item" onclick="changeSlide('{{ asset('storage/' . $multiImage->image) }}', this)">
                                            <img src="{{ asset('storage/' . $multiImage->image) }}" alt="{{ $product->title }} Gallery">
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Main Slider Display -->
                            <div class="col-9">
                                <div class="main-slide-container position-relative">
                                    <img id="mainProductImg" class="main-slide-img" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                                    <span class="badge bg-primary text-white position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">
                                        {{ $product->category->name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Product Detail Content -->
                <div class="col-lg-6">
                    @php
                        $labourCharges = ($product->labour_charges !== null && $product->labour_charges !== '') ? (float) $product->labour_charges : null;
                    @endphp
                    <div class="product-detail-box">
                        <h2 class="fw-bold mb-1" style="color:var(--primary-navy);">{{ $product->title }}</h2>
                        <div class="text-muted small mb-3">Category: {{ $product->category->name }}</div>
                        <div class="detail-price">${{ number_format($product->price, 2) }}</div>

                        @if($labourCharges !== null)
                            <div class="small text-secondary mb-3">
                                <i class="bi bi-wrench-adjustable me-1"></i>Labour / installation charges:
                                <strong class="text-dark">${{ number_format($labourCharges, 2) }}</strong>
                            </div>
                        @endif

                        <p class="text-secondary mb-4" style="font-size:0.95rem; line-height:1.65;">
                            {!! $product->description ?? 'No description available for this product.' !!}
                        </p>

                        <!-- Specs / Addons Dynamic Table -->
                        @php
                            // Because 'addons' is cast to 'array' in your model, it's automatically an array of associative arrays
                            $addons = is_array($product->addons) ? $product->addons : json_decode($product->addons, true);
                        @endphp

                        @if(!empty($addons))
                            <div class="spec-table-box mb-4">
                                @foreach($addons as $addon)
                                    <div class="spec-row">
                                        <span class="fw-semibold text-secondary">{{ $addon['key'] ?? '' }}</span>
                                        <span class="fw-bold text-dark">{{ $addon['value'] ?? '' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Buttons Form Matching Cart Add -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <!-- Labor Checkbox inside form -->
                            <div class="labor-checkbox-card mb-4">
                                <div class="form-check d-flex align-items-start gap-2 m-0">
                                    <input class="form-check-input mt-1" type="checkbox" name="has_labor" id="addLaborCheck" value="1" {{ $labourCharges !== null ? 'checked' : 'disabled' }} style="cursor: pointer; width:20px; height:20px;">
                                    <label class="form-check-label" for="addLaborCheck" style="cursor: pointer;">
                                        <strong class="d-block text-dark">
                                            Add installation / labor
                                            @if($labourCharges !== null)
                                                <span class="text-success">(+${{ number_format($labourCharges, 2) }})</span>
                                            @endif
                                        </strong>
                                        <small class="text-secondary d-block" style="font-size:0.8rem; line-height:1.4;">
                                            @if($labourCharges !== null)
                                                Labour charges of ${{ number_format($labourCharges, 2) }} will be added. This will collect service address and create a technician-matching path during checkout.
                                            @else
                                                Labour charges are not available for this product.
                                            @endif
                                        </small>
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('shop') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold" style="font-size:0.9rem;">Back to Shop</a>
                                <button type="submit" class="btn btn-primary-custom px-5 py-2">Add to Cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function changeSlide(imgUrl, thumbElement) {
            let mainImg = document.getElementById('mainProductImg');
            mainImg.style.opacity = '0.3';
            setTimeout(() => {
                mainImg.src = imgUrl;
                mainImg.style.opacity = '1';
            }, 150);

            document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
            thumbElement.classList.add('active');
        }
    </script>

@endsection