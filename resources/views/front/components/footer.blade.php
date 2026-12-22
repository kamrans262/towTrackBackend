<!-- Footer -->
<footer class="main-footer pt-5 pb-3">
    <div class="container">
        <!-- Top Section -->
        <div class="row footer-top-row pb-4 mb-4">
            <!-- Logo & Description Section -->
            <div class="col-12 col-lg-3 mb-4 mb-lg-0">
                <img src="{{ asset('frontend/images/logo.png') }}" 
                     alt="TowTrackWhiz Logo" 
                     class="footer-logo-img mb-3" />
                <p class="footer-description">
                    Report, Retrieve, Relax - Your trusted tow tracking companion.
                </p>
            </div>

            <!-- Home Links -->
            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="footer-heading">Home</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('home') }}">Services</a></li>
                    <li><a href="{{ route('about_us') }}">About Us</a></li>
                    <li><a href="{{ route('contact_us') }}">Contact Us</a></li>
                    <li><a href="{{ route('lookups') }}">Lookup</a></li>
                    <li><a href="javascript:void(0)">Vehicle</a></li>
                </ul>
            </div>

            <!-- Resources Links -->
            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="footer-heading">Resources</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms_and_conditions') }}">Terms of Service</a></li>
                    <li><a href="javascript:void(0)">Support Center</a></li>
                    <li><a href="javascript:void(0)">FAQs</a></li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div class="col-12 col-md-6 col-lg-5 mt-4 mt-md-0">
                <h6 class="footer-heading">Contact</h6>
                <div class="footer-contact-info">
                    <p class="footer-contact-item mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        <a href="mailto:contact@towtrackwhiz.com">contactus@towtrackwhiz.com</a>
                    </p>
                    <p class="footer-contact-item mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <a href="tel:+18778894323">+1 (877) 889-4323</a>
                    </p>
                    <p class="footer-contact-item text-muted small mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Available: Monday - Friday, 9am - 6pm EST
                    </p>
                </div>

                <!-- Download App Section -->
                <div class="footer-app-download mt-3">
                    <p class="fw-semibold mb-2">Download Our App</p>

                    <a href="https://apps.apple.com/pk/app/towtrackwhiz/id6752371341" target="_blank" class="me-2">
                        <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                            alt="Download on the App Store"
                            style="height:45px;">
                    </a>

                    <a href="https://play.google.com/store/apps/details?id=com.gmprod.towtrackwhiz" target="_blank">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                            alt="Get it on Google Play"
                            style="height:45px;">
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="footer-bottom-row pt-3 border-top">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="footer-copyright mb-0">
                        TowTrackWhiz, Inc. All rights reserved.
                    </p>
                </div>
                <div class="col-12 col-md-6 text-center text-md-end">
                    <div class="footer-social-links">
                        <a href="javascript:void(0)" class="footer-social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="javascript:void(0)" class="footer-social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="javascript:void(0)" class="footer-social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.instagram.com/towtrackwhiz?igsh=MTQzcDU0YmozbWFsbA%3D%3D&utm_source=qr" target="_blank" class="footer-social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>