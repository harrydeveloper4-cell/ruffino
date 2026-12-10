@extends('layouts.app')

@section('content')


<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">Shop</h1>
            </div>
        </div>
    </div>
</section>


    <section class="section-padding bg-page-inner">
        <div class="container">
            <!-- Header matching Image 79 -->
            <div class="section-header mb-5">
                <span class="section-tag">EQUIPMENT + SERVICE</span>
                <h2 class="section-title">Shop products and attach labor where needed</h2>
                <p class="section-desc">
                    The labor checkbox turns a normal product checkout into a service-triggering order flow with dispatch potential after payment.
                </p>
            </div>

            <div class="row g-4">
                <!-- Left Filters Sidebar (Matching Image 79) -->
                <div class="col-lg-3">
                    <div class="shop-filter-card sticky-top" style="top: 100px;">
                        <h5 class="shop-filter-title"><i class="bi bi-funnel text-primary"></i> Filters</h5>
                        <div class="d-flex flex-column gap-1">
                            <button class="shop-filter-btn active" onclick="filterCategory('all', this)">All</button>
                            @foreach ($categories as $category)
                                <button class="shop-filter-btn" onclick="filterCategory('{{ $category->name }}', this)">{{ $category->name }}</button>
                            @endforeach                            
                        </div>
                    </div>
                </div>

                <!-- Right Product Grid (Matching Image 79) -->
                <div class="col-lg-9">
                    <div class="row g-4" id="productGrid">
                        <!-- Product 1: Commercial Pool Pump -->
                        @foreach ($products as $product)
                        <div class="col-md-6 col-xl-4 product-item" data-category="{{ $product->category->name }}">
                            <div class="product-card">
                                <div class="product-img-box">
                                    <img src="{{ asset('storage/'.$product->image  ) }}" alt="{{ $product->title }}">
                                    @if($product->labour_charges !== null && $product->labour_charges !== '')
                                        <span class="product-badge-labor"><i class="bi bi-wrench-adjustable me-1"></i> Labour ${{ number_format((float) $product->labour_charges, 2) }}</span>
                                    @endif
                                </div>
                                <div class="product-body">
                                    <h4 class="product-title">{{ $product->title }}</h4>
                                    <div class="product-category">{{ $product->description }}</div>
                                    <div class="product-price">${{ $product->price }}</div>
                                    @if($product->labour_charges !== null && $product->labour_charges !== '')
                                        <div class="small text-secondary mb-2">
                                            <i class="bi bi-wrench-adjustable me-1"></i>Labour charges: ${{ number_format((float) $product->labour_charges, 2) }}
                                        </div>
                                    @endif
                                    <a href="{{ route('shop-detail', $product->slug) }}" class="btn btn-view-product">View Product</a>
                                </div>
                            </div>
                        </div>
                        @endforeach

                       
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    function filterCategory(cat, btn) {
        document.querySelectorAll('.shop-filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        let items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            if (cat === 'all' || item.getAttribute('data-category') === cat) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
    </script>


@endsection