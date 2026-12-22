@extends('front.layouts.front')

@section('title', 'Home - TowTrackWhiz')

@section('styles')

@endsection

@section('content')
   <section class="hero">
    <div class="container">
      <h1>Track, retrieve, and stay alert with</h1>
      <h2>TowTrackWhiz</h2>
      <div class="map-container">
        <img src="{{asset('frontend')}}/images/landing-map.png" alt="map" class="map-pic">
      </div>

      <!-- Buttons -->
      <div class="mt-4">
        <a href="{{route('user.register')}}" class="btn btn-outline-info btn-lg">Sign Up</a>
        <a href="{{route('user.login')}}" class="btn btn-info btn-lg text-white me-3">Login</a>
      </div>
    </div>
  </section>
@endsection

@section('scripts')

@endsection
