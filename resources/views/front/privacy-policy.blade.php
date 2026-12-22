@extends('front.layouts.front')

@section('title', 'Privacy Policy - TowTrackWhiz')

@section('styles')
    <style>
        /* Figma Design matching styles */
        .privacy-content-wrapper {
            background-color: white;
            padding: 60px 0; /* Adjust vertical spacing */
        }
        
        .privacy-title {
            font-family: 'Roboto', sans-serif;
            font-weight: 800;
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 5px;
        }

        .last-updated {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 40px;
        }

        .privacy-content-wrapper h2 {
            font-family: 'Roboto', sans-serif;
            margin-top: 40px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #0cd2dd; /* Cyan underline from design */
            font-weight: 700;
            color: #2c3e50;
            font-size: 1.8rem;
        }

        .privacy-content-wrapper h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #333;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .privacy-content-wrapper p, 
        .privacy-content-wrapper li {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #555;
            margin-bottom: 15px;
        }

        .privacy-content-wrapper ul {
            padding-left: 20px;
            list-style-type: disc;
        }

        .privacy-content-wrapper ul li {
            margin-bottom: 10px;
        }

        /* Highlight specific text like email/links */
        .contact-info-list b {
            color: #333;
        }
        
        /* Matching the specific font weight for intro/bold text */
        .fw-bold-custom {
            font-weight: 700;
            color: #333;
        }
    </style>
@endsection

@section('content')
    <main class="privacy-policy-main">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="privacy-content-wrapper">
                        <div class="text-center mb-5">
                            <h1 class="privacy-title" style="margin-top: 100px">Privacy Policy</h1>
                            <p class="last-updated">Last Updated: October 2025</p>
                        </div>

                        <section id="introduction">
                            <h2>1. Introduction</h2>
                            <p>
                                Welcome to <b>TowTrack Whiz</b> (“we,” “our,” or “us”). We respect your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use the TowTrack Whiz mobile application, website, and related services (collectively, the “Service”).
                            </p>
                            <p>
                                By using TowTrack Whiz, you consent to the practices described in this Privacy Policy.
                            </p>
                        </section>

                        <section id="info-we-collect">
                            <h2>2. Information We Collect</h2>
                            <p>We collect the following categories of personal information to provide and improve our services:</p>

                            <h3>A. Personal Information</h3>
                            <ul>
                                <li>Name</li>
                                <li>Email address</li>
                                <li>Phone number</li>
                                <li>State of residence</li>
                            </ul>

                            <h3>B. Vehicle Information</h3>
                            <ul>
                                <li>Vehicle make, model, and color</li>
                                <li>Vehicle Identification Number (VIN)</li>
                            </ul>

                            <h3>C. Location Data</h3>
                            <p>
                                We collect your real time location to provide alerts and notifications about high tow zones, nearby towing facilities, and local towing regulations. Location data is collected only when you enable location permissions in the app.
                            </p>

                            <h3>D. Usage Data</h3>
                            <p>
                                We may collect information about your device and app usage, such as device type, operating system, app version, and activity within the app, to help us improve performance and user experience.
                            </p>
                        </section>

                        <section id="use-of-info">
                            <h2>3. How We Use Your Information</h2>
                            <p>We use the information we collect for the following purposes:</p>
                            <ul>
                                <li>To <b>create and manage your account</b> within the app.</li>
                                <li>To <b>notify you of high-risk towing zones</b> based on your location.</li>
                                <li>To <b>assist in vehicle retrieval</b> and provide guidance on towing regulations and fees.</li>
                                <li>To <b>analyze trends and improve</b> the accuracy of towing alerts and zone data.</li>
                                <li>To <b>communicate with you</b> about updates, new features, or important service changes.</li>
                            </ul>
                            <p class="fw-bold-custom">We do not sell your personal information.</p>
                        </section>

                        <section id="sharing-disclosure">
                            <h2>4. Data Sharing and Disclosure</h2>
                            <p>We may share your information in the following limited circumstances:</p>
                            <ul>
                                <li><b>Service Providers:</b> With trusted third party vendors who assist in app functionality (e.g., hosting, analytics, or notifications).</li>
                                <li><b>Legal Compliance:</b> When required by law or to respond to lawful requests, such as subpoenas or government inquiries.</li>
                                <li><b>Protection of Rights:</b> When necessary to protect the rights, property, or safety of TowTrack Whiz, our users, or others.</li>
                            </ul>
                            <p>We do not share, sell, or rent your information for marketing or advertising purposes.</p>
                        </section>

                        <section id="privacy-rights">
                            <h2>5. International and State Specific Privacy Rights</h2>
                            <p>TowTrackWhiz primarily serves users across the United States. However, we recognize that individuals in certain regions may have specific privacy rights under local laws.</p>
                            
                            <h3>European Economic Area (EEA) and United Kingdom (UK)</h3>
                            <p>
                                If you are a resident of the European Economic Area or the United Kingdom, you have certain data protection rights under the General Data Protection Regulation (GDPR). While TowTrackWhiz primarily serves U.S. users, we respect these rights and will handle personal data in accordance with applicable laws.
                            </p>
                            
                            <h3>California Residents (CCPA Notice)</h3>
                            <p>
                                If you are a California resident, you have rights under the California Consumer Privacy Act (CCPA) and the California Privacy Rights Act (CPRA). TowTrackWhiz does not currently sell or share personal data as defined under these laws. If you are a California resident, you may contact us at <b>contactus@towtrackwiz.com</b> to request access to, correction of, or deletion of any personal information we may have collected about you.
                            </p>
                        </section>

                        <section id="data-retention">
                            <h2>6. Data Retention</h2>
                            <p>
                                We retain personal information only for as long as necessary to provide our services and fulfill the purposes outlined in this policy, unless a longer retention period is required by law.
                            </p>
                            <p>
                                Users may delete their data at any time through the app settings or by contacting us directly.
                            </p>
                        </section>

                        <section id="rights-choices">
                            <h2>7. Your Rights and Choices</h2>
                            <p>You have the following rights regarding your personal data:</p>
                            <ul>
                                <li><b>Access:</b> Request access to the personal information we hold about you.</li>
                                <li><b>Deletion:</b> Request permanent deletion of your data (“Right to Be Forgotten”).</li>
                                <li><b>Control:</b> Manage or delete your personal information directly in the app.</li>
                            </ul>
                            <p>To exercise your rights, please contact us at <b>contactus@towtrackwiz.com</b>.</p>
                        </section>

                        <section id="data-security">
                            <h2>8. Data Security</h2>
                            <p>
                                We implement reasonable administrative, technical, and physical security measures to protect your information against unauthorized access, disclosure, alteration, or destruction.
                            </p>
                            <p>
                                While we strive to use commercially acceptable means to protect your data, no method of transmission or storage is 100% secure.
                            </p>
                        </section>

                        <section id="childrens-privacy">
                            <h2>9. Children’s Privacy</h2>
                            <p>
                                TowTrackWhiz is not intended for children under the age of 18. We do not knowingly collect or solicit personal information from minors. If you believe a child has provided us with personal information, please contact us immediately at <b>contactus@towtrackwiz.com</b> so we can remove it.
                            </p>
                        </section>

                        <section id="policy-changes">
                            <h2>10. Changes to This Privacy Policy</h2>
                            <p>
                                We may update this Privacy Policy from time to time. The “Last Updated” date at the top of this page reflects the most recent revision. Continued use of the Service after any updates constitutes acceptance of the revised policy.
                            </p>
                        </section>

                        <section id="contact-us">
                            <h2>11. Contact Us</h2>
                            <p>If you have any questions, concerns, or complaints about this Privacy Policy or our practices, please contact us at:</p>
                            <ul class="list-unstyled contact-info-list">
                                <li><b>Email:</b> contactus@towtrackwiz.com</li>
                                <li><b>Website:</b> https://towtrackwhiz.com/</li>
                            </ul>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection