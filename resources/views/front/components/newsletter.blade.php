<!-- Newsletter Section -->
<section class="newsletter-section py-5">
    <div class="container">
        <div class="newsletter-wrapper rounded-4 shadow-sm p-4 p-md-5" style="background-color: #e6fbfc">
            <div class="row align-items-center">
                <!-- Left Side - Content & Form -->
                <div class="col-md-6 col-lg-7 mb-4 mb-md-0">
                    <h2 class="newsletter-heading fw-bold mb-3 text-dark">
                        Enter Your Email to get<br>latest news
                    </h2>
                    
                    <form class="newsletter-form-wrapper" id="subscription-form">
                        @csrf
                        <div class="newsletter-input-group d-flex align-items-center">
                            <input type="email" 
                                   name="email" 
                                   class="form-control newsletter-email-input" 
                                   placeholder="towtrackwhiz@gmail.com" 
                                   required />
                            <button type="submit" class="btn newsletter-submit-btn">
                                Subscribe Now
                            </button>
                        </div>
                    </form>
                    
                    <p id="subscribe-msg" class="mt-3 text-success fw-semibold" style="display:none;"></p>
                </div>

                <!-- Right Side - Illustration -->
                <div class="col-md-6 col-lg-5 text-center">
                    <div class="newsletter-illustration-wrapper">
                        <img src="{{ asset('frontend/images/newsletter-illustration.png') }}" 
                             alt="Newsletter Subscribe" 
                             class="img-fluid newsletter-illustration">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>