@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">News</h1>
            </div>
        </div>
    </div>
</section>

    <section class="section-padding bg-page-inner">
        <div class="container">
            <!-- Header matching Image 17 -->
            <div class="section-header">
                <span class="section-tag">NEWS & EVENTS</span>
                <h1 class="section-title">A proper updates center replacing the currently thin calendar page</h1>
                <p class="section-desc">
                    The current News & Events page is mostly a newsletter sign-up area. This upgraded frontend turns it into an announcements, class dates, and seasonal updates hub.
                </p>
            </div>

            <!-- Split Section Matching Image 17: Upcoming updates & Newsletter -->
            <div class="row g-4 mt-2">
                <!-- Left: Upcoming updates -->
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100">
                        <h3 class="fw-bold mb-4" style="color:var(--primary-navy); font-size:1.35rem;">Upcoming updates</h3>

                        <div class="d-flex flex-column gap-3">
                            @foreach($news as $item)
                            <div class="p-3 bg-light rounded-4 border border-light text-secondary fw-semibold" style="font-size:0.92rem;">
                                {{ $item->title }}
                            </div>
                            @endforeach
                            <!-- <div class="p-3 bg-light rounded-4 border border-light text-secondary fw-semibold" style="font-size:0.92rem;">
                                Spring CPO certification enrollment window now open
                            </div>
                            <div class="p-3 bg-light rounded-4 border border-light text-secondary fw-semibold" style="font-size:0.92rem;">
                                Commercial maintenance scheduling for pre-season pool checks
                            </div>
                            <div class="p-3 bg-light rounded-4 border border-light text-secondary fw-semibold" style="font-size:0.92rem;">
                                New service coverage announcements for selected markets
                            </div> -->
                        </div>

                    </div>
                </div>

                <!-- Right: Newsletter -->
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 bg-white rounded-4 shadow-sm border border-light h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="fw-bold mb-2" style="color:var(--primary-navy); font-size:1.35rem;">Newsletter</h3>
                            <p class="text-secondary mb-4" style="font-size:0.92rem;">Seasonal, security, and promotional updates</p>
                            
                            <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to Ruffino Seasonal Bulletins!'); this.reset();">
                                <div class="mb-4">
                                    <input type="email" class="form-control rounded-4 p-3 border border-light" placeholder="Your email address" required style="font-size:0.95rem;">
                                </div>
                                <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold" style="font-size:1rem;">
                                    Subscribe
                                </button>
                            </form>
                        </div>

                        <div class="mt-4 pt-3 border-top border-light">
                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i> We deliver actionable commercial facility maintenance tips, not spam.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    
@endsection