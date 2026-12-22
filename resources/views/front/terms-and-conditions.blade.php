@extends('front.layouts.front')

@section('title', 'Terms and Conditions - TowTrackWhiz')

@section('styles')
<style>
    /* Terms of Service Page Styling - Figma Design Match */
    .terms-of-service-main {
        background-color: #E8F8FA;
        min-height: 100vh;
        padding-top: 120px;
        padding-bottom: 60px;
    }
    
    .tos-content-wrapper {
        background-color: transparent;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .tos-main-heading {
        font-size: 2rem;
        font-weight: 700;
        color: #2C3E50;
        text-align: center;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    
    .tos-last-updated {
        font-size: 0.95rem;
        color: #6C757D;
        text-align: center;
        margin-bottom: 2.5rem;
        font-weight: 400;
    }
    
    .tos-content-wrapper h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #2C3E50;
        margin-top: 2rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #00DFE0;
    }
    
    .tos-content-wrapper h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #2C3E50;
        margin-top: 1.25rem;
        margin-bottom: 0.75rem;
    }
    
    .tos-content-wrapper p {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #4A5568;
        margin-bottom: 1rem;
    }
    
    .tos-content-wrapper ul {
        padding-left: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .tos-content-wrapper ul li {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #4A5568;
        margin-bottom: 0.5rem;
    }
    
    .tos-content-wrapper a {
        color: #0CD2DD;
        text-decoration: none;
        font-weight: 500;
    }
    
    .tos-content-wrapper a:hover {
        text-decoration: underline;
    }
    
    .tos-content-wrapper b,
    .tos-content-wrapper strong {
        color: #2C3E50;
        font-weight: 600;
    }
    
    .tos-contact-list {
        list-style: none;
        padding-left: 0;
    }
    
    .tos-contact-list li {
        margin-bottom: 0.5rem;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .terms-of-service-main {
            padding-top: 100px;
            padding-bottom: 40px;
        }
        
        .tos-main-heading {
            font-size: 1.65rem;
        }
        
        .tos-last-updated {
            font-size: 0.875rem;
        }
        
        .tos-content-wrapper h2 {
            font-size: 1.05rem;
        }
        
        .tos-content-wrapper p,
        .tos-content-wrapper ul li {
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 576px) {
        .tos-main-heading {
            font-size: 1.45rem;
        }
        
        .tos-content-wrapper h2 {
            font-size: 1rem;
        }
    }
</style>
@endsection

@section('content')
<main class="terms-of-service-main">
    <div class="container">
        <div class="tos-content-wrapper">
            <h1 class="tos-main-heading mt-5">Terms of Service for TowTrackWhiz</h1>
            <p class="tos-last-updated">Last Updated: October 2025</p>

            <p>
                Welcome to <b>TowTrackWhiz</b> ("TowTrackWhiz," "we," "our," or "us"). These Terms of Service ("Terms") govern your access to and use of the TowTrackWhiz mobile application, website, and any related services (collectively, the "Service").
            </p>
            <p>
                By accessing or using the Service, you agree to be bound by these Terms and our <a href="{{route('privacy_policy')}}">Privacy Policy</a> (which explains how we handle your data). If you do not agree, please discontinue use of the Service.
            </p>

            <h2>1. Eligibility</h2>
            <p>To use TowTrackWhiz, you must:</p>
            <ul>
                <li>Be at least 16 years old or the legal age of majority in your jurisdiction.</li>
                <li>Have the authority to agree to these Terms.</li>
                <li>Use the Service only for lawful purposes and in accordance with these Terms.</li>
            </ul>

            <h2>2. Description of the Service</h2>
            <p>TowTrackWhiz provides drivers with tools and insights to navigate towing related challenges, including:</p>
            <ul>
                <li>Real-time alerts about high-risk towing zones.</li>
                <li>Information about local towing regulations.</li>
                <li>Guidance on towing and storage fees.</li>
                <li>Assistance with locating and retrieving towed vehicles.</li>
                <li>A community-driven platform for shared insights and updates.</li>
            </ul>

            <h2>3. Account Registration</h2>
            <p>To access certain features, you may need to create an account with accurate information.</p>

            <h2>4. User Responsibilities</h2>
            <p>By using the Service, you agree not to misuse it or violate any laws, and to respect the rights of others.</p>

            <h2>5. Location Data and Accuracy</h2>
            <p>The Service relies on GPS and user-reported data. Accuracy is not guaranteed.</p>

            <h2>6. Intellectual Property</h2>
            <p>All content, features, and materials within the Service are owned by TowTrackWhiz or its licensors.</p>

            <h2>7. License to Use</h2>
            <p>You are granted a limited, revocable, personal license to use the Service.</p>

            <h2>8. Third-Party Services</h2>
            <p>We may link to or integrate third-party platforms. Their terms apply separately.</p>

            <h2>9. Termination</h2>
            <p>We may suspend or terminate accounts that violate these Terms or applicable law.</p>

            <h2>10. Disclaimers</h2>
            <p>The Service is provided "as is" without warranties of accuracy, reliability, or fitness.</p>

            <h2>11. Limitation of Liability</h2>
            <p>TowTrackWhiz LLC shall not be liable for indirect or consequential damages.</p>

            <h2>12. Indemnification</h2>
            <p>You agree to indemnify TowTrackWhiz against claims arising from your misuse of the Service.</p>

            <h2>13. Changes to These Terms</h2>
            <p>We may update these Terms periodically. Continued use means acceptance of updates.</p>

            <h2>14. Governing Law</h2>
            <p>These Terms are governed by the laws of the State of Texas, USA.</p>

            <h2>15. Contact Us</h2>
            <p>If you have questions about these Terms or our Service, please contact us:</p>
            <ul class="tos-contact-list">
                <li><b>Team:</b> TowTrackWhiz Legal Team</li>
                <li><b>Email:</b> <a href="mailto:contactus@towtrackwiz.com">contactus@towtrackwiz.com</a></li>
                <li><b>Website:</b> https://towtrackwhiz.com</li>
            </ul>

            <h2>16. Copyright & Content Rights</h2>
            <p>© 2025 TowTrackWhiz LLC. All rights reserved.</p>

            <p>
                TowTrackWhiz LLC confirms ownership of all original app content, design, and branding. Any third-party materials, icons, or data integrated into the app are used under appropriate licenses or permissions.
            </p>

            <p>
                Users may upload images or text as part of community reports. By submitting such content, users confirm that they own or have permission to share it and grant TowTrackWhiz LLC a limited license to display and use that content within the app.
            </p>

            <p>
                If you believe any content on TowTrackWhiz infringes on your rights, please contact us at
                <a href="mailto:contactus@towtrackwiz.com">contactus@towtrackwiz.com</a> so we can review and, if necessary, remove the material.
            </p>
        </div>
    </div>
</main>
@endsection

@section('scripts')
@endsection