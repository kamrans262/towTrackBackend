@extends('front.layouts.front')

@section('title', 'About Us - TowTrackWhiz')

@section('styles')
<style>
  /* ----------------- About Us Page Styling (Updated to Match Figma) ----------------- */

/* About Hero Section */
.about-hero-section {
    background-color: #FFFFFF;
    padding-top: 140px !important;
    padding-bottom: 80px !important;
}

.about-hero-section h1 {
    font-size: 2.75rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 1.5rem;
}

.about-hero-section p {
    font-size: 1.05rem;
    color: #5A6C7D;
    line-height: 1.7;
    max-width: 900px;
    margin: 0 auto 1rem;
}

/* Helps Drivers Section */
.helps-drivers-section {
    background-color: #E8F8FA;
    padding-top: 80px !important;
    padding-bottom: 80px !important;
}

.helps-drivers-section h2 {
    font-size: 2.25rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 3rem;
}

.helps-drivers-section .check-icon-wrapper {
    width: 32px;
    height: 32px;
    background-color: #0CD2DD;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.helps-drivers-section .fa-check {
    color: #FFFFFF;
    font-size: 16px;
}

.helps-drivers-section p {
    font-size: 1rem;
    color: #5A6C7D;
    line-height: 1.6;
    margin: 0;
}

.helps-drivers-section .text-muted {
    font-size: 1.05rem;
    font-style: italic;
    color: #5A6C7D;
}

/* Mission and Vision Section */
.mission-vision-section {
    background-color: #FFFFFF;
    padding-top: 80px !important;
    padding-bottom: 80px !important;
}

.mission-vision-section .col-12 > div {
    height: 100%;
    padding: 3rem;
    text-align: center;
    border-radius: 12px;
}

.mission-vision-section h2 {
    font-size: 2rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 1.5rem;
}

.mission-vision-section p {
    font-size: 1.05rem;
    color: #5A6C7D;
    line-height: 1.7;
    margin: 0;
}

/* Mission Card - Yellow */
.mission-vision-section .col-12:first-child > div {
    background-color: #FFF9E6;
    border-top: 5px solid #FFD700;
}

/* Vision Card - Blue */
.mission-vision-section .col-12:last-child > div {
    background-color: #E8F8FA;
    border-top: 5px solid #0CD2DD;
}

/* Goals Section */
.goals-section {
    background-color: #E8F8FA;
    padding-top: 80px !important;
    padding-bottom: 80px !important;
}

.goals-section h2 {
    font-size: 2.25rem;
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 3rem;
}

.goals-section .goal-icon-wrapper {
    width: 36px;
    height: 36px;
    background-color: #FFD700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.goals-section .fa-check {
    color: #2C3E50;
    font-size: 18px;
    font-weight: bold;
}

.goals-section p {
    font-size: 1.05rem;
    color: #2C3E50;
    font-weight: 600;
    line-height: 1.6;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 991px) {
    .about-hero-section {
        padding-top: 120px !important;
        padding-bottom: 60px !important;
    }
    
    .about-hero-section h1 {
        font-size: 2.25rem;
    }
    
    .about-hero-section p {
        font-size: 0.95rem;
    }
    
    .helps-drivers-section,
    .mission-vision-section,
    .goals-section {
        padding-top: 60px !important;
        padding-bottom: 60px !important;
    }
    
    .helps-drivers-section h2,
    .goals-section h2 {
        font-size: 2rem;
    }
    
    .mission-vision-section h2 {
        font-size: 1.75rem;
    }
}

@media (max-width: 768px) {
    .about-hero-section {
        padding-top: 100px !important;
        padding-bottom: 50px !important;
    }
    
    .about-hero-section h1 {
        font-size: 1.85rem;
    }
    
    .about-hero-section p {
        font-size: 0.9rem;
        padding: 0 15px;
    }
    
    .helps-drivers-section h2,
    .goals-section h2 {
        font-size: 1.75rem;
    }
    
    .mission-vision-section h2 {
        font-size: 1.5rem;
    }
    
    .mission-vision-section .col-12 > div {
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    
    .helps-drivers-section p,
    .goals-section p {
        font-size: 0.95rem;
    }
    
    .mission-vision-section p {
        font-size: 0.95rem;
    }
    
    .helps-drivers-section .text-muted {
        font-size: 0.95rem;
    }
}

@media (max-width: 576px) {
    .about-hero-section {
        padding-top: 90px !important;
        padding-bottom: 40px !important;
    }
    
    .about-hero-section h1 {
        font-size: 1.65rem;
    }
    
    .about-hero-section p {
        font-size: 0.88rem;
    }
    
    .helps-drivers-section,
    .mission-vision-section,
    .goals-section {
        padding-top: 50px !important;
        padding-bottom: 50px !important;
    }
    
    .helps-drivers-section h2,
    .goals-section h2 {
        font-size: 1.5rem;
    }
    
    .mission-vision-section h2 {
        font-size: 1.35rem;
    }
    
    .mission-vision-section .col-12 > div {
        padding: 1.5rem;
    }
    
    .helps-drivers-section .check-icon-wrapper,
    .goals-section .goal-icon-wrapper {
        width: 28px;
        height: 28px;
    }
    
    .helps-drivers-section .fa-check {
        font-size: 14px;
    }
    
    .goals-section .fa-check {
        font-size: 16px;
    }
    
    .helps-drivers-section p,
    .goals-section p {
        font-size: 0.88rem;
    }
    
    .mission-vision-section p {
        font-size: 0.88rem;
    }
    
    .helps-drivers-section .text-muted {
        font-size: 0.9rem;
        padding: 0 10px;
    }
}
</style>
@endsection

@section('content')
    <!-- Hero Section - About TowTrackWhiz -->
    <section class="about-hero-section py-5" style="background-color: #FFFFFF; padding-top: 140px !important; padding-bottom: 80px !important;">
      <div class="container">
        <div class="text-center mb-5">
          <h1 class="fw-bold mb-3" style="font-size: 2.75rem; color: #2C3E50;">About TowTrackWhiz</h1>
          <p class="text-muted mx-auto" style="max-width: 900px; font-size: 1.05rem; line-height: 1.7;">
            TowTrackWhiz was created to put drivers back in control of an industry that often leaves them confused, stressed, and in the dark. No one should feel helpless when their car gets towed.
          </p>
          <p class="text-muted mx-auto" style="max-width: 900px; font-size: 1.05rem; line-height: 1.7;">
            We combine technology and community to give drivers clarity before and after towing happens — helping them make smarter parking decisions and recover their vehicles with confidence.
          </p>
        </div>
      </div>
    </section>

    <!-- TowTrackWhiz Helps Drivers Section -->
    <section class="helps-drivers-section py-5" style="background-color: #E8F8FA; padding-top: 80px !important; padding-bottom: 80px !important;">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold mb-4" style="font-size: 2.25rem; color: #2C3E50;">TowTrackWhiz Helps Drivers:</h2>
        </div>
        
        <div class="row g-4">
          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #0CD2DD; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #FFFFFF; font-size: 16px;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0" style="font-size: 1rem; color: #5A6C7D; line-height: 1.6;">
                  Quickly determine where their vehicle was towed and how to retrieve it
                </p>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #0CD2DD; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #FFFFFF; font-size: 16px;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0" style="font-size: 1rem; color: #5A6C7D; line-height: 1.6;">
                  Identify high-risk towing areas before they park
                </p>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #0CD2DD; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #FFFFFF; font-size: 16px;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0" style="font-size: 1rem; color: #5A6C7D; line-height: 1.6;">
                  Receive real-time alerts from other drivers when tow activity is nearby
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-5">
          <p class="text-muted" style="font-size: 1.05rem; font-style: italic;">
            We're not just building an app — we're building transparency into a system that hasn't had it.
          </p>
        </div>
      </div>
    </section>

    <!-- Mission and Vision Section -->
    <section class="mission-vision-section py-5" style="background-color: #FFFFFF; padding-top: 80px !important; padding-bottom: 80px !important;">
      <div class="container">
        <div class="row g-5">
          <!-- Mission Card -->
          <div class="col-12 col-md-6">
            <div class="h-100 p-5 text-center" style="background-color: #FFF9E6; border-radius: 12px; border-top: 5px solid #FFD700;">
              <h2 class="fw-bold mb-4" style="font-size: 2rem; color: #2C3E50;">Our Mission</h2>
              <p class="mb-0" style="font-size: 1.05rem; color: #5A6C7D; line-height: 1.7;">
                To empower drivers with tools, real-time alerts, and practical information that help them avoid predatory towing and navigate towing situations with confidence.
              </p>
            </div>
          </div>

          <!-- Vision Card -->
          <div class="col-12 col-md-6">
            <div class="h-100 p-5 text-center" style="background-color: #E8F8FA; border-radius: 12px; border-top: 5px solid #0CD2DD;">
              <h2 class="fw-bold mb-4" style="font-size: 2rem; color: #2C3E50;">Our Vision</h2>
              <p class="mb-0" style="font-size: 1.05rem; color: #5A6C7D; line-height: 1.7;">
                A future where drivers are informed, protected, and no longer blindsided by towing — regardless of where they park.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Goals Section -->
    <section class="goals-section py-5" style="background-color: #E8F8FA; padding-top: 80px !important; padding-bottom: 80px !important;">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold mb-4" style="font-size: 2.25rem; color: #2C3E50;">TowTrackWhiz Goals</h2>
        </div>
        
        <div class="row g-4">
          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #FFD700; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #2C3E50; font-size: 18px; font-weight: bold;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 fw-semibold" style="font-size: 1.05rem; color: #2C3E50; line-height: 1.6;">
                  Make towing information transparent and accessible for drivers everywhere
                </p>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #FFD700; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #2C3E50; font-size: 18px; font-weight: bold;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 fw-semibold" style="font-size: 1.05rem; color: #2C3E50; line-height: 1.6;">
                  Build a trusted, community-powered alert network
                </p>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-start">
              <div class="me-3 flex-shrink-0">
                <div class="d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #FFD700; border-radius: 50%;">
                  <i class="fas fa-check" style="color: #2C3E50; font-size: 18px; font-weight: bold;"></i>
                </div>
              </div>
              <div>
                <p class="mb-0 fw-semibold" style="font-size: 1.05rem; color: #2C3E50; line-height: 1.6;">
                  Support fairer parking and towing practices through visibility and education
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

@section('scripts')

@endsection