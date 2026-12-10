<!-- FOOTER -->
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-brand">
                        <a href="{{ route('index') }}"><img src="{{ asset($site_setting->footer_logo) }}" alt=""></a>
                    </div>
                    <p class="footer-desc">
                        Commercial CPO training, pool consulting, maintenance, and equipment support powered as one connected digital platform.
                    </p>
                    <div class="footer-contact-item">
                        <i class="bi bi-envelope text-primary"></i>
                        <span>{{ $site_setting->email }}</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-telephone text-primary"></i>
                        <span>{{ $site_setting->phone }}</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading">Company</h6>
                    <ul class="footer-links list-unstyled">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('specialization') }}">Specialization</a></li>
                        <li><a href="{{ route('news') }}">News & Events</a></li>
                    </ul>
                </div>

                <!-- <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading">Portals</h6>
                    <ul class="footer-links list-unstyled">
                        <li><a href="#portal">Individuals</a></li>
                        <li><a href="#portal">Organizations</a></li>
                        <li><a href="#portal">Sign In</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div> -->

                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Policies & Updates</h6>
                    <p class="footer-desc mb-2">Privacy Policy & Terms</p>
                    <p class="footer-desc mb-3">Newsletter sign up for seasonal, security, and promotional updates.</p>
                    <form action="{{ route('newsletter-submit') }}" method="post" class="newsletter-form d-flex gap-2">
                        @csrf
                        <input type="email" name="email" id="email" required class="form-control rounded-pill px-3" placeholder="Email address" required>
                        <button type="submit" class="btn btn-primary-custom px-4">Join</button>
                    </form>
                </div>
            </div>
        </div>
    </footer>