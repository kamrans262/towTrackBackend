@extends('front.layouts.front')

@section('title', 'Our Services - TowTrackWhiz')

@section('styles')
<style>
    /* Hero Section Variant 2 */
.hero-variant2 {
  background: url('frontend/images/hero-bg.png') no-repeat center center/cover; /* full-size background image */
  min-height: 100vh; /* full viewport height */
  display: flex;
  align-items: center;
  justify-content: flex-start; /* content left aligned */
  padding-left: 120px; /* Figma left spacing */
  padding-right: 120px; /* balance right padding */
  color: #000;
  position: relative;
  box-sizing: border-box; /* include padding in width */
  background-position: top;
}
.hero-content {
    width: 100%;
    max-width: 500px;
    /* text-align: center; */
    top: 130px;
    position: absolute;
    line-height: 2px;
}

/* Heading */
.hero-content h1 {
    font-family: 'Roboto', sans-serif;
    font-weight: 600;
    font-size: 49px;
    line-height: 1.2;
    text-transform: capitalize;
    margin-bottom: 20px;
    color: #0CD2DD;
}


.hero-content h1 span {
    font-family: 'Roboto', sans-serif;
    font-weight: 600;
    text-transform: capitalize;
    color: #000000;
}

/* Buttons */
.hero-buttons .btn {
  width: 135px; /* half of 412px each */
  
  font-weight: 600;
  margin-right: 12px; /* gap 12px */
  border-radius: 5px;
}

.hero-buttons .btn:last-child {
  margin-right: 0;
}

/* Responsive adjustments */
@media (max-width: 1440px) {
  .hero-variant2 {
    padding-left: 80px;
    padding-right: 80px;
  }
}

@media (max-width: 1200px) {
  .hero-variant2 {
    padding-left: 50px;
    padding-right: 50px;
  }

  .hero-content h1 {
    font-size: 60px;
  }
}

@media (max-width: 992px) {
  .hero-variant2 {
    justify-content: center; /* center content on smaller screens */
    padding-left: 30px;
    padding-right: 30px;
  }

  .hero-content {
    max-width: 90%; /* scale down content */
    text-align: center;
  }

  .hero-content h1 {
    font-size: 50px;
  }
}

@media (max-width: 576px) {
  .hero-content h1 {
    font-size: 32px;
  }

  .hero-buttons .btn {
    width: 100%; /* full width on mobile */
    margin: 10px 0;
  }
}


  </style>
@endsection

@section('content')
   <section class="hero-variant2 d-flex align-items-center">
    <div class="text-center hero-content">
        <h1>Track, retrieve, and stay alert with <span>TowTrackWhiz</span></h1>
        <div class="hero-buttons mt-4">
        <a href="#" class="btn bg-color-white text-color-info text-color-info">Sign Up</a>
        <a href="#" class="btn btn-info text-color-white">Login</a>
        </div>
    </div>
    </section>
@endsection

@section('scripts')

@endsection
