@extends('front.layouts.front')

@section('title', 'Contact Us - TowTrackWiz')

@section('styles')
<style>
  /* ----------------- Contact Us Page Styling (Figma Design) ----------------- */

/* Contact Us Hero Section */
.contact-us-hero-section {
    background-color: #F1FBFC;
    padding-top: 140px;
    padding-bottom: 50px;
}

.contact-us-main-heading {
    font-size: 2.75rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 1rem;
}

.contact-us-subtitle {
    font-size: 1.05rem;
    color: #5A6C7D;
    line-height: 1.7;
}

/* Email Contact Section */
.email-contact-section {
    background-color: #FFFFFF;
    padding-top: 60px;
    padding-bottom: 40px;
}

.email-contact-card {
    background-color: #E8F8FA !important;
    border: none;
    padding: 3rem 2rem !important;
    transition: all 0.3s ease;
}

.email-contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

.email-icon-wrapper {
    width: 90px;
    height: 90px;
    background-color: #0CD2DD;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
}

.email-icon-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: brightness(0) invert(1);
}

.email-contact-title {
    font-size: 1.4rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.email-contact-link {
    font-size: 1.15rem;
    color: #0CD2DD;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.email-contact-link:hover {
    color: #0AB8C3;
    text-decoration: underline;
}

/* Response Time Banner */
.response-time-banner {
    background-color: #A5FBFF;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    text-align: center;
}

.response-time-banner p {
    font-size: 0.95rem;
    color: #2C3E50;
    font-weight: 500;
    margin: 0;
}

/* Data & Privacy Section */
.data-privacy-section {
    background-color: #F8F9FA;
    padding-top: 60px;
    padding-bottom: 80px;
}

.data-privacy-card {
    background-color: #E8F0F6 !important;
    border: 1px solid #D8E4EC;
    padding: 3rem 2.5rem !important;
}

.data-privacy-heading {
    font-size: 1.75rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 1.25rem;
}

.data-privacy-text {
    font-size: 1rem;
    color: #5A6C7D;
    line-height: 1.8;
}

.data-privacy-text a {
    transition: all 0.3s ease;
}

.data-privacy-text a:hover {
    color: #0AB8C3 !important;
    text-decoration: underline !important;
}

/* Responsive Design for Contact Us */
@media (max-width: 991px) {
    .contact-us-hero-section {
        padding-top: 120px;
        padding-bottom: 40px;
    }
    
    .contact-us-main-heading {
        font-size: 2.25rem;
    }
    
    .contact-us-subtitle {
        font-size: 0.95rem;
        padding: 0 20px;
    }
    
    .email-contact-card {
        padding: 2.5rem 1.5rem !important;
    }
    
    .data-privacy-card {
        padding: 2.5rem 2rem !important;
    }
}

@media (max-width: 768px) {
    .contact-us-hero-section {
        padding-top: 100px;
        padding-bottom: 30px;
    }
    
    .contact-us-main-heading {
        font-size: 1.85rem;
    }
    
    .contact-us-subtitle {
        font-size: 0.9rem;
    }
    
    .contact-us-subtitle br {
        display: none;
    }
    
    .email-contact-section {
        padding-top: 40px;
        padding-bottom: 30px;
    }
    
    .email-contact-card {
        padding: 2rem 1.25rem !important;
        text-align: center !important;
    }
    
    .email-icon-wrapper {
        width: 75px;
        height: 75px;
        padding: 15px;
        margin: 0 auto 1rem auto !important;
    }
    
    .email-contact-title {
        font-size: 1.2rem;
    }
    
    .email-contact-link {
        font-size: 1rem;
    }
    
    .response-time-banner {
        padding: 0.85rem 1.25rem;
    }
    
    .response-time-banner p {
        font-size: 0.88rem;
    }
    
    .data-privacy-section {
        padding-top: 40px;
        padding-bottom: 60px;
    }
    
    .data-privacy-card {
        padding: 2rem 1.5rem !important;
    }
    
    .data-privacy-heading {
        font-size: 1.5rem;
    }
    
    .data-privacy-text {
        font-size: 0.9rem;
    }
    
    .data-privacy-text br {
        display: none;
    }
}

@media (max-width: 576px) {
    .contact-us-main-heading {
        font-size: 1.65rem;
    }
    
    .contact-us-subtitle {
        font-size: 0.85rem;
    }
    
    .email-contact-card {
        padding: 1.75rem 1rem !important;
    }
    
    .email-icon-wrapper {
        width: 65px;
        height: 65px;
        padding: 12px;
    }
    
    .email-contact-title {
        font-size: 1.1rem;
    }
    
    .email-contact-link {
        font-size: 0.9rem;
        word-break: break-all;
    }
    
    .data-privacy-card {
        padding: 1.75rem 1.25rem !important;
    }
    
    .data-privacy-heading {
        font-size: 1.35rem;
    }
    
    .data-privacy-text {
        font-size: 0.85rem;
    }
}
</style>
@endsection

@section('content')
{{-- Contact Us Hero Section --}}
<section class="contact-us-hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h1 class="contact-us-main-heading mb-3">Contact Us</h1>
                <p class="contact-us-subtitle mb-0">
                    Have a question, feedback, or partnership inquiry?<br>
                    We're happy to hear from you.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Email Contact Card Section --}}
<section class="email-contact-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="email-contact-card bg-white shadow-sm rounded-4 p-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="email-icon-wrapper">
                                <img src="{{asset('frontend')}}/images/icons/email.svg" alt="Email Icon" class="email-icon-img">
                            </div>
                        </div>
                        <div class="col text-start">
                            <h3 class="email-contact-title mb-2">Email</h3>
                            <a href="mailto:contactus@towtrackwhiz.com" class="email-contact-link">
                                contactus@towtrackwhiz.com
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="response-time-banner mt-3">
                    <p class="mb-0">We typically respond within 1-2 business days.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Data & Privacy Requests Section --}}
<section class="data-privacy-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="data-privacy-card bg-light rounded-4 p-5 text-center">
                    <h2 class="data-privacy-heading mb-3">Data & Privacy Requests</h2>
                    <p class="data-privacy-text mb-0">
                        Looking to delete your account or manage your data?<br>
                        Please review our <a href="#" class="text-decoration-none fw-semibold" style="color: #0CD2DD;">privacy & data</a> policy for instructions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')

@endsection