@extends('front.layouts.front')

@section('title', 'Our Services - TowTrackWhiz')

@section('styles')
<style>
/* Services Page Custom Styles */
.services-page-wrapper {
    background-color: #E8F8FA;
    min-height: 100vh;
    padding-top: 140px;
    padding-bottom: 60px;
}

.services-header-section {
    text-align: center;
    margin-bottom: 50px;
}

.services-page-title {
    font-size: 2.75rem;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 20px;
}

.services-page-subtitle {
    font-size: 1.05rem;
    color: #5A6C7D;
    line-height: 1.7;
    max-width: 750px;
    margin: 0 auto;
}

/* Service Cards Container */
.services-cards-container {
    background-color: #FFFFFF;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 60px;
}

/* Individual Service Card */
.service-card-item {
    background-color: #FFFFFF;
    border: 1px solid #E8EEF2;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 20px;
}

.service-card-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    border-color: #0CD2DD;
}

.service-card-icon {
    width: 100px;
    height: 100px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.service-card-icon img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.service-card-content {
    width: 100%;
}

.service-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.launching-soon-badge {
    background-color: #FFF3CD;
    color: #856404;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.service-card-description {
    font-size: 0.95rem;
    color: #5A6C7D;
    line-height: 1.7;
    margin-bottom: 0;
}

/* Cities Support Section */
.cities-support-section {
    text-align: center;
    margin-top: 60px;
}

.cities-support-title {
    font-size: 2.25rem;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 20px;
}

.cities-support-description {
    font-size: 1rem;
    color: #5A6C7D;
    line-height: 1.8;
    max-width: 950px;
    margin: 0 auto 50px;
}

/* Benefit Cards */
.benefit-cards-row {
    margin-top: 40px;
}

.benefit-card-item {
    background-color: #FFFFFF;
    border: 1px solid #E8EEF2;
    border-radius: 12px;
    padding: 35px 25px;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.benefit-card-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    border-color: #0CD2DD;
}

.benefit-card-icon {
    width: 120px;
    height: 120px;
    background-color: #E8F8FA;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
}

.benefit-card-icon img {
    width: 80px;
    height: 80px;
    object-fit: contain;
}

.benefit-card-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 15px;
}

.benefit-card-description {
    font-size: 0.95rem;
    color: #5A6C7D;
    line-height: 1.7;
    margin-bottom: 0;
}

/* Responsive Design */
@media (max-width: 991px) {
    .services-page-wrapper {
        padding-top: 120px;
    }
    
    .services-page-title {
        font-size: 2.25rem;
    }
    
    .cities-support-title {
        font-size: 2rem;
    }
    
    .services-cards-container {
        padding: 30px 20px;
    }
}

@media (max-width: 768px) {
    .services-page-wrapper {
        padding-top: 100px;
    }
    
    .services-page-title {
        font-size: 1.85rem;
    }
    
    .services-page-subtitle {
        font-size: 0.95rem;
        padding: 0 15px;
    }
    
    .cities-support-title {
        font-size: 1.75rem;
    }
    
    .cities-support-description {
        font-size: 0.9rem;
        padding: 0 15px;
    }
    
    .service-card-item {
        padding: 25px;
    }
    
    .service-card-icon {
        width: 80px;
        height: 80px;
    }
    
    .service-card-title {
        font-size: 1.1rem;
    }
    
    .service-card-description {
        font-size: 0.9rem;
    }
    
    .benefit-card-icon {
        width: 100px;
        height: 100px;
    }
    
    .benefit-card-icon img {
        width: 65px;
        height: 65px;
    }
}

@media (max-width: 576px) {
    .services-page-wrapper {
        padding-top: 90px;
        padding-bottom: 40px;
    }
    
    .services-page-title {
        font-size: 1.65rem;
    }
    
    .cities-support-title {
        font-size: 1.5rem;
    }
    
    .services-cards-container {
        padding: 20px 15px;
        border-radius: 15px;
    }
    
    .service-card-item {
        padding: 20px;
        gap: 15px;
    }
    
    .service-card-icon {
        width: 70px;
        height: 70px;
    }
    
    .service-card-title {
        font-size: 1rem;
        gap: 5px;
    }
    
    .launching-soon-badge {
        font-size: 0.65rem;
        padding: 3px 10px;
    }
    
    .service-card-description {
        font-size: 0.85rem;
    }
    
    .benefit-card-item {
        padding: 25px 20px;
        margin-bottom: 20px;
    }
}
</style>
@endsection

@section('content')
<div class="services-page-wrapper">
    <div class="container">
        <!-- Header Section -->
        <div class="services-header-section">
            <h1 class="services-page-title">Our Services</h1>
            <p class="services-page-subtitle">
                TowTrackWhiz is more than an app — we're building services that empower drivers 
                and bring transparency to the towing industry.
            </p>
        </div>

        <!-- Service Cards Container -->
        <div class="services-cards-container">
            <div class="row">
                <!-- Towed Vehicle Lookup -->
                <div class="col-12 col-md-6">
                    <div class="service-card-item">
                        <div class="service-card-icon">
                            <img src="{{asset('frontend/images/towed-lookup.png')}}" alt="Towed Vehicle Lookup">
                        </div>
                        <div class="service-card-content">
                            <h3 class="service-card-title">
                                Towed Vehicle Lookup
                                {{-- <span class="launching-soon-badge">Launching Soon</span> --}}
                            </h3>
                            <p class="service-card-description">
                                Quickly find out if your vehicle was towed, where it's located, and how to retrieve it — without the runaround.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Towing Dispute Guides -->
                <div class="col-12 col-md-6">
                    <div class="service-card-item">
                        <div class="service-card-icon">
                            <img src="{{asset('frontend/images/towing-dispute.png')}}" alt="Towing Dispute Guides">
                        </div>
                        <div class="service-card-content">
                            <h3 class="service-card-title">
                                Towing Dispute Guides
                                <span class="launching-soon-badge">Launching Soon</span>
                            </h3>
                            <p class="service-card-description">
                                Step-by-step guidance to help drivers understand their rights and navigate unfair or predatory towing situations.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Towing Hot Zone Maps -->
                <div class="col-12 col-md-6">
                    <div class="service-card-item">
                        <div class="service-card-icon">
                            <img src="{{asset('frontend/images/towing-hot-map.png')}}" alt="Towing Hot Zone Maps">
                        </div>
                        <div class="service-card-content">
                            <h3 class="service-card-title">Towing Hot Zone Maps</h3>
                            <p class="service-card-description">
                                Visual heatmaps showing where towing happens most often so drivers can park smarter and avoid risk.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Community Alerts -->
                <div class="col-12 col-md-6">
                    <div class="service-card-item">
                        <div class="service-card-icon">
                            <img src="{{asset('frontend/images/community-alert.png')}}" alt="Community Alerts">
                        </div>
                        <div class="service-card-content">
                            <h3 class="service-card-title">Community Alerts</h3>
                            <p class="service-card-description">
                                Real-time, community-powered alerts when tow trucks are spotted nearby — helping drivers protect each other.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cities Support Section -->
        <div class="cities-support-section">
            <h2 class="cities-support-title">Built to Support Cities & Communities</h2>
            <p class="cities-support-description">
                Tow TrackWhiz works alongside cities, districts, and community organizations to bring greater transparency to towing activity 
                and parking enforcement. Our platform helps surface trends, reduce resident confusion, and support smarter communication 
                between cities and drivers.
            </p>

            <!-- Benefit Cards -->
            <div class="row benefit-cards-row g-4">
                <!-- Data-Informed Insights -->
                <div class="col-12 col-md-4">
                    <div class="benefit-card-item">
                        <div class="benefit-card-icon">
                            <img src="{{asset('frontend/images/data-insights.png')}}" alt="Data-Informed Insights">
                        </div>
                        <h4 class="benefit-card-title">Data-Informed Insights</h4>
                        <p class="benefit-card-description">
                            Aggregated, anonymized towing activity patterns that help identify high-impact areas and recurring issues.
                        </p>
                    </div>
                </div>

                <!-- Improved Resident Experience -->
                <div class="col-12 col-md-4">
                    <div class="benefit-card-item">
                        <div class="benefit-card-icon">
                            <img src="{{asset('frontend/images/improved-experience.png')}}" alt="Improved Resident Experience">
                        </div>
                        <h4 class="benefit-card-title">Improved Resident Experience</h4>
                        <p class="benefit-card-description">
                            Tools that help residents locate towed vehicles faster and better understand local parking rules.
                        </p>
                    </div>
                </div>

                <!-- Smarter Communication -->
                <div class="col-12 col-md-4">
                    <div class="benefit-card-item">
                        <div class="benefit-card-icon">
                            <img src="{{asset('frontend/images/smarter-communication.png')}}" alt="Smarter Communication">
                        </div>
                        <h4 class="benefit-card-title">Smarter Communication</h4>
                        <p class="benefit-card-description">
                            Shared insights that support clearer signage, guidance, and proactive outreach.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

@endsection