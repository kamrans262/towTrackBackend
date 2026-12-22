@extends('front.layouts.front')

@section('title', 'Home - TowTrackWhiz')

@section('styles')
    <style>
        .pac-container {
            z-index: 9999 !important;
        }
        
        /* Hero Background Styles */
        .hero-section {
            background-image: url('{{ asset("frontend/images/hero-background.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 600px;
            position: relative;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(12, 210, 221, 0.1) 0%, rgba(12, 210, 221, 0.05) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        /* Towing Heatmap Modal Button */
        .heatmap-trigger {
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .heatmap-trigger:hover {
            transform: scale(1.02);
        }
        
        /* Feature Cards */
        .feature-card-new {
            background: white;
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            height: 100%;
        }
        
        .feature-card-new:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(12, 210, 221, 0.2);
            border-color: #0cd2dd;
        }
        
        .feature-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #a5fbff 0%, #d8fdff 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .feature-icon-wrapper img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }
        
        /* City Cards */
        .city-lookup-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
        }
        
        .city-lookup-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .city-image-wrapper {
            height: 180px;
            overflow: hidden;
            position: relative;
        }
        
        .city-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .emergency-badge {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 15px;
        }
        
        /* Trust Section */
        .trust-section {
            background: linear-gradient(135deg, #0cd2dd 0%, #09b8c2 100%);
            color: white;
            border-radius: 30px;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }
        
        .trust-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .trust-section::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }
        
        .trust-content {
            position: relative;
            z-index: 1;
        }
        
        /* How It Works Cards */
        .how-it-works-card {
            background: white;
            border-radius: 25px;
            padding: 0;
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }
        
        .how-it-works-card.yellow-border {
            border-color: #ffd700;
            background: linear-gradient(to bottom, #fffbea 0%, #ffffff 100%);
        }
        
        .how-it-works-card.cyan-border {
            border-color: #0cd2dd;
            background: linear-gradient(to bottom, #e5f9fb 0%, #ffffff 100%);
        }
        
        .how-it-works-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .card-image-section {
            height: 200px;
            overflow: hidden;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card-image-section img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .card-content-section {
            padding: 25px;
        }
        
        /* Newsletter Section */
        .newsletter-new {
            background: white;
            border-radius: 25px;
            padding: 50px 30px;
        }
        
        .newsletter-illustration {
            max-width: 300px;
            margin: 0 auto;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}" />
@endsection

@section('content')
    <!-- Hero Section with Background -->
    <section class="hero-section d-flex align-items-center">
        <div class="container hero-content">
            <div class="row align-items-center">
                <!-- Left Column: Text + Buttons -->
                <div class="col-lg-6 mb-4 mb-lg-0 text-center text-lg-start">
                    <h1 class="home-hero-heading fs-49 text-capitalize font-family-inter fw-600 mb-4" style="color: white">
                        Never Lose Track Of Your Towed Car
                    </h1>
                    <p class="lead text-muted mb-4">Real time towing alerts built for drivers.</p>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <button class="btn btn-dark px-4 py-3 fw-semibold rounded-pill" 
                                data-bs-toggle="modal" 
                                data-bs-target="#heatmapModal">
                            Check Towing Activity
                        </button>
                        <a @auth href="javascript:void(0);" @endauth @guest href="{{ route('login') }}" @endguest
                           class="btn btn-warning px-4 py-3 fw-semibold rounded-pill openReportTow">
                            Report a Tow
                        </a>
                    </div>
                </div>

                <!-- Right Column: Illustration -->
                {{-- <div class="col-lg-6">
                    <div class="text-center">
                        <img src="{{ asset('frontend/images/hero-tow-truck.png') }}" 
                             alt="Tow Truck" 
                             class="img-fluid" 
                             style="max-width: 600px;">
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

   <!-- Tow Tracking Benefits Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-heading fw-bold text-dark mb-3">
                    Tow Tracking for Busy City Drivers
                </h2>
            </div>

            <div class="row g-4">
                <!-- Avoid Costly Fees Card -->
                <div class="col-md-6">
                    <div class="benefit-card p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #0cd2dd 0%, #09b8c2 100%);">
                        <div class="row align-items-center h-100">
                            <div class="col-md-6 text-white">
                                <h4 class="fw-bold mb-3">Avoid Costly Impound Fees</h4>
                                <p class="mb-0">Find your towed car quickly so you can avoid expensive fees.</p>
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-center">
                                <img src="{{ asset('frontend/images/avoid-fees-illustration.png') }}" 
                                    alt="Avoid Fees" 
                                    class="img-fluid benefit-card-img">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Real-Time Visibility Card -->
                <div class="col-md-6">
                    <div class="benefit-card p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);">
                        <div class="row align-items-center h-100">
                            <div class="col-md-6">
                                <h4 class="fw-bold mb-3 text-dark">Real-Time Towing Visibility</h4>
                                <p class="mb-0 text-dark">Get instant notifications and see where your car has been towed.</p>
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-center">
                                <img src="{{ asset('frontend/images/realtime-visibility-illustration.png') }}" 
                                    alt="Real-Time" 
                                    class="img-fluid benefit-card-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Section -->
            <div class="trust-section mt-5">
                <div class="trust-content">
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-4 mb-md-0">
                            <h3 class="fw-bold mb-4">Trusted by 100+ City Drivers</h3>
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-check-circle me-3 mt-1"></i>
                                <p class="mb-0">Real-time surprises with community-powered reports.</p>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-check-circle me-3 mt-1"></i>
                                <p class="mb-0">Avoid towing surprises with community-powered reports.</p>
                            </div>
                            <div class="d-flex align-items-start mb-4">
                                <i class="fas fa-check-circle me-3 mt-1"></i>
                                <p class="mb-0">Built to help urban drivers stay informed.</p>
                            </div>
                            <button class="btn btn-warning px-5 py-3 fw-semibold rounded-pill">
                                Built for city drivers
                            </button>
                        </div>
                        <div class="col-md-5">
                            <img src="{{ asset('frontend/images/trust-illustration.png') }}" 
                                alt="Trust" 
                                class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How TowTrackWhiz Works -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-heading fw-bold text-dark mb-3">
                    How TowTrackWhiz Works
                </h2>
            </div>

            <div class="row g-4">
                <!-- Stay Alert Card -->
                <div class="col-md-4">
                    <div class="how-it-works-card yellow-border">
                        <div class="card-image-section">
                            <img src="{{ asset('frontend/images/stay-alert-illustration.png') }}" 
                                 alt="Stay Alert">
                        </div>
                        <div class="card-content-section">
                            <h5 class="fw-bold mb-3">Stay Alert in Tow Zone</h5>
                            <p class="text-muted mb-4">Receive alerts before you park in a tow zone.</p>
                            <button class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                                View City
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Find Your Car Card -->
                <div class="col-md-4">
                    <div class="how-it-works-card cyan-border">
                        <div class="card-image-section">
                            <img src="{{ asset('frontend/images/find-car-illustration.png') }}" 
                                 alt="Find Car">
                        </div>
                        <div class="card-content-section">
                            <h5 class="fw-bold mb-3">Find Your Towed Car</h5>
                            <p class="text-muted mb-4">Locate your towed vehicle quickly and easily.</p>
                            <button class="btn btn-warning rounded-pill px-4 py-2 fw-semibold">
                                View City
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report Tows Card -->
                <div class="col-md-4">
                    <div class="how-it-works-card yellow-border">
                        <div class="card-image-section">
                            <img src="{{ asset('frontend/images/report-tows-illustration.png') }}" 
                                 alt="Report Tows">
                        </div>
                        <div class="card-content-section">
                            <h5 class="fw-bold mb-3">Report Tows to Help Others</h5>
                            <p class="text-muted mb-4">Report tows to alert fellow city drivers.</p>
                            <button class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                                View City
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Who Towed My Car Section -->
  <section class="py-5 bg-light">
      <div class="container">
          <div class="text-center mb-5">
              <h2 class="section-heading fw-bold text-dark mb-2">
                  Who Towed My Car?
              </h2>
          </div>

          <div class="row g-4 mb-4">
              @foreach ($lookups as $lookup)
                  <div class="col-12 col-md-6 col-lg-4">
                      <div class="city-card shadow-sm rounded-4 overflow-hidden bg-white h-100 openLookupModal" 
                          data-city="{{ $lookup['city_code'] }}">
                          <!-- City Image -->
                          <div class="city-card-image">
                              <img src="{{ asset('frontend/images/city-map-placeholder.png') }}" 
                                  alt="{{ $lookup['city_name'] }}"
                                  class="w-100">
                              {{-- <img src="{{ asset('frontend/images/city-maps/' . strtolower(str_replace(' ', '-', $lookup['city_name'])) . '.png') }}" 
                                  alt="{{ $lookup['city_name'] }}"
                                  class="w-100"> --}}
                          </div>
                          
                          <!-- City Info -->
                          <div class="p-3 text-center">
                              <h5 class="fw-bold mb-3 city-card-title">
                                  {{ $lookup['city_name'] }} {{ $lookup['city_code'] }}
                              </h5>
                              
                              <!-- Action Buttons -->
                              <div class="d-flex gap-2 justify-content-center">
                                  <button class="btn btn-dark btn-sm px-3 py-2 rounded-pill fw-semibold city-view-btn">
                                      View City
                                  </button>
                                  <button class="btn btn-warning btn-sm px-3 py-2 rounded-pill fw-semibold city-check-btn">
                                      Check Tow Info
                                  </button>
                              </div>
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>

          <!-- View All Cities Button -->
          <div class="text-center mt-4">
              {{-- <a href="{{ route('all-cities') }}" class="view-all-cities-link fw-semibold">
                  View All Cities <i class="fas fa-arrow-right ms-2"></i>
              </a> --}}
              <a href="" class="view-all-cities-link fw-semibold">
                  View All Cities <i class="fas fa-arrow-right ms-2"></i>
              </a>
          </div>
      </div>
  </section>

    <!-- Key Features Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="section-heading fw-bold text-dark mb-3">
                Key Features
            </h2>
            <p class="lead text-muted mb-5">
                There are some key features for Towtrackwhiz
            </p>

            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="feature-card-new">
                        <div class="feature-icon-wrapper">
                            <img src="{{ asset('frontend/images/home/icons/location.png') }}" alt="Locate">
                        </div>
                        <h5 class="fw-bold mb-3">Locate Vehicles</h5>
                        <p class="text-muted small">Never Lose Sight of Your Car — We'll Guide You Right to It.</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card-new">
                        <div class="feature-icon-wrapper">
                            <img src="{{ asset('frontend/images/home/icons/bell.png') }}" alt="Alerts">
                        </div>
                        <h5 class="fw-bold mb-3">Alerts</h5>
                        <p class="text-muted small">Stay Informed With Instant Alerts About Towing Or Parking Activity.</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card-new">
                        <div class="feature-icon-wrapper">
                            <img src="{{ asset('frontend/images/home/icons/safe.png') }}" alt="Safe Zones">
                        </div>
                        <h5 class="fw-bold mb-3">Safe Zones</h5>
                        <p class="text-muted small">Set Safe Zones So You Know Your Car Is Always In a Secure Spot</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="feature-card-new">
                        <div class="feature-icon-wrapper">
                            <img src="{{ asset('frontend/images/home/icons/community.png') }}" alt="Badges">
                        </div>
                        <h5 class="fw-bold mb-3">Community Badges</h5>
                        <p class="text-muted small">Earn Badges As You Engage, Share, And Grow With The Community</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @auth
        <!-- Registered Vehicles Section -->
        <section class="registered-vehicles py-5 bg-light">
            <div class="container text-center">
                <h2 class="section-heading fw-bold text-dark mb-2">
                    Registered Vehicles
                </h2>
                <p class="lead text-muted mb-5">
                    Total: {{ $vehicles->count() }} {{ Str::plural('Vehicle', $vehicles->count()) }}
                </p>

                <div class="vehicle-table-wrapper mx-auto">
                    <div class="row align-items-center mb-3 p-3 shadow-sm bg-white radius-20 heading-row">
                        <div class="col-6 col-md-2 text-start fw-bold">Vehicle</div>
                        <div class="col-6 col-md-2 text-center text-md-start fw-bold">Make</div>
                        <div class="col-6 col-md-2 text-center text-md-start fw-bold">Model</div>
                        <div class="col-6 col-md-2 text-center text-md-start fw-bold">Year</div>
                        <div class="col-6 col-md-2 text-center text-md-start fw-bold">Status</div>
                        <div class="col-6 col-md-2 text-center text-md-start fw-bold">Actions</div>
                    </div>

                    @forelse ($vehicles as $vehicle)
                        <div class="row vehicle-data-row align-items-center mb-3 p-3 shadow-sm bg-white radius-20">
                            <div class="col-6 col-md-2 d-flex align-items-center text-start">
                                <div class="car-icon-wrapper d-flex justify-content-center align-items-center me-2">
                                    <img src="{{ asset('frontend/images/home/icons/car.svg') }}" alt="Car Icon" class="vehicle-icon" />
                                </div>
                                <div class="d-block">
                                    <span class="fw-bold d-block car-name">{{ $vehicle->make ?? 'N/A' }} </span>
                                    <span class="text-muted small">{{ ucfirst($vehicle->license_plate ?? 'N/A') }}</span>
                                </div>
                            </div>

                            <div class="col-6 col-md-2 text-center text-md-start" data-label="Make:">{{ $vehicle->make }}</div>
                            <div class="col-6 col-md-2 text-center text-md-start" data-label="Model:">{{ $vehicle->model ?? '—' }}</div>
                            <div class="col-6 col-md-2 text-center text-md-start" data-label="Year:">{{ $vehicle->year }}</div>
                            <div class="col-6 col-md-2 text-center text-md-start">
                                <span class="badge bg-{{ $vehicle->status == 'Active' ? 'success' : ($vehicle->status == 'Inactive' ? 'secondary' : 'warning') }}">
                                    {{ $vehicle->status }}
                                </span>
                            </div>

                            <div class="col-6 col-md-2 text-center text-md-start action-icons">
                                <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-sm">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-sm">
                                    <i class="fa fa-edit text-dark"></i>
                                </a>
                                <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="border-0 bg-transparent p-0">
                                        <i class="fa fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No vehicles registered yet.</p>
                    @endforelse
                </div>

                <div class="d-flex justify-content-center mt-4 gap-3">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-info btn-lg px-5 fw-semibold rounded-pill">
                        Show All
                    </a>
                    <a href="{{ route('vehicles.create') }}" class="btn text-white bg-info btn-lg px-5 fw-semibold rounded-pill">
                        Add Vehicle
                    </a>
                </div>
            </div>
        </section>
    @endauth

    <!-- Heatmap Modal -->
    <div class="modal fade" id="heatmapModal" tabindex="-1" aria-labelledby="heatmapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 25px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="heatmapModalLabel">Towing Heatmap</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="heatmap" style="width:100%; height:500px; border-radius:20px; overflow:hidden;"></div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        const alertsData = @json($alerts);
    </script>
    
    <script>
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                if (!window.location.search.includes('latitude')) {
                    const params = new URLSearchParams(window.location.search);
                    params.set('latitude', lat);
                    params.set('longitude', lng);
                    window.location.search = params.toString();
                }
            }, function(error) {
                console.warn("Location access denied:", error.message);
            });
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places,visualization"></script>

    <script>
        let reportMap, reportMarker, autocomplete, geocoder;

        function initReportTowMap() {
            const fallbackLocation = {lat: 40.7128, lng: -74.006};
            geocoder = new google.maps.Geocoder();

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (pos) => initializeReportTowMap({lat: pos.coords.latitude, lng: pos.coords.longitude}),
                    () => initializeReportTowMap(fallbackLocation)
                );
            } else {
                initializeReportTowMap(fallbackLocation);
            }
        }

        function initializeReportTowMap(location) {
            const mapDiv = document.getElementById("map");
            if (!mapDiv) return;

            reportMap = new google.maps.Map(mapDiv, {
                center: location,
                zoom: 13,
            });

            reportMarker = new google.maps.Marker({
                position: location,
                map: reportMap,
                draggable: true,
            });

            const input = document.getElementById("locationInput");
            if (input) {
                autocomplete = new google.maps.places.Autocomplete(input, {
                    types: ['geocode'],
                    fields: ["geometry", "formatted_address", "name"],
                });

                autocomplete.bindTo("bounds", reportMap);
                autocomplete.addListener("place_changed", () => {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) return;
                    reportMap.panTo(place.geometry.location);
                    reportMarker.setPosition(place.geometry.location);
                    updateLocationInputs(place.geometry.location.lat(), place.geometry.location.lng(), place.formatted_address);
                });
            }

            reportMap.addListener("click", (e) => updateLocationInputs(e.latLng.lat(), e.latLng.lng()));
            reportMarker.addListener("dragend", (e) => updateLocationInputs(e.latLng.lat(), e.latLng.lng()));
        }

        function updateLocationInputs(lat, lng, address = null) {
            const latInput = document.getElementById("latitude");
            const lngInput = document.getElementById("longitude");
            const locInput = document.getElementById("locationInput");

            if (latInput) latInput.value = lat;
            if (lngInput) lngInput.value = lng;

            if (address) {
                if (locInput) locInput.value = address;
            } else if (geocoder) {
                geocoder.geocode({location: {lat, lng}}, (results, status) => {
                    if (status === "OK" && results[0] && locInput)
                        locInput.value = results[0].formatted_address;
                });
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById("reportTowModal");
            if (modal) {
                modal.addEventListener("shown.bs.modal", () => {
                    setTimeout(() => {
                        initReportTowMap();
                        if (reportMap) google.maps.event.trigger(reportMap, "resize");
                    }, 300);
                });
            }
        });
    </script>

    <script>
        const rawAlerts = @json($alerts ?? []);
        let hotMap;
        const defaultCenter = {lat: 31.582045, lng: 74.329376};

        function initHotZonesMap() {
            const el = document.getElementById('heatmap');
            if (!el) return;

            hotMap = new google.maps.Map(el, {
                center: defaultCenter,
                zoom: 12,
                mapTypeId: 'roadmap',
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    pos => {
                        const userLoc = {lat: pos.coords.latitude, lng: pos.coords.longitude};
                        hotMap.setCenter(userLoc);
                        hotMap.setZoom(13);

                        new google.maps.Marker({
                            position: userLoc,
                            map: hotMap,
                            title: "Your Current Location",
                            draggable: false
                        });

                        drawZones(rawAlerts, userLoc);
                    },
                    err => {
                        drawZones(rawAlerts, defaultCenter);
                    }, {maximumAge: 60000, timeout: 8000}
                );
            } else {
                drawZones(rawAlerts, defaultCenter);
            }

            addHeatLegend();
        }

        function drawZones(alerts, center) {
            if (!hotMap._hotZoneCircles) hotMap._hotZoneCircles = [];
            hotMap._hotZoneCircles.forEach(c => c.setMap(null));
            hotMap._hotZoneCircles = [];

            if (!alerts || alerts.length === 0) return;

            const GRID_PRECISION = 0.02;
            const groups = {};

            alerts.forEach(a => {
                const lat = parseFloat(a.latitude || a.lat || 0);
                const lng = parseFloat(a.longitude || a.lng || 0);
                if (!lat || !lng) return;

                const keyLat = (Math.round(lat / GRID_PRECISION) * GRID_PRECISION).toFixed(5);
                const keyLng = (Math.round(lng / GRID_PRECISION) * GRID_PRECISION).toFixed(5);
                const key = `${keyLat},${keyLng}`;

                groups[key] = groups[key] || {lat: parseFloat(keyLat), lng: parseFloat(keyLng), alerts: []};
                groups[key].alerts.push(a);
            });

            Object.values(groups).forEach(group => {
                const count = group.alerts.length;
                let color = '#4CAF50';
                if (count >= 5 && count <= 9) color = '#FFA726';
                if (count >= 10) color = '#EF5350';

                const radiusMeters = Math.min(2000, 500 + (count * 80));

                const circle = new google.maps.Circle({
                    strokeColor: color,
                    strokeOpacity: 0.9,
                    strokeWeight: 2,
                    fillColor: color,
                    fillOpacity: 0.18,
                    map: hotMap,
                    center: {lat: group.lat, lng: group.lng},
                    radius: radiusMeters,
                });

                const sample = group.alerts[0];
                const infoHtml = `
                    <div style="min-width:160px;">
                        <strong>${count} alert${count>1?'s':''}</strong><br>
                        ${sample.location ? `<div style="font-size:13px;color:#555">${sample.location}</div>` : ''}
                        <div style="margin-top:6px;font-size:12px;color:#777">Click for details</div>
                    </div>
                `;
                const infowindow = new google.maps.InfoWindow({content: infoHtml});

                circle.addListener('click', (ev) => {
                    infowindow.setPosition(ev.latLng || circle.getCenter());
                    infowindow.open(hotMap);
                });

                hotMap._hotZoneCircles.push(circle);
            });

            const bounds = new google.maps.LatLngBounds();
            Object.values(groups).forEach(g => bounds.extend({lat: g.lat, lng: g.lng}));
            bounds.extend(center);
            if (!bounds.isEmpty()) hotMap.fitBounds(bounds);
        }

        function addHeatLegend() {
            const legendWrapper = document.createElement('div');
            legendWrapper.style.position = 'relative';
            legendWrapper.style.margin = '10px';

            const toggleBtn = document.createElement('div');
            toggleBtn.innerHTML = '🛈';
            toggleBtn.style.background = '#00BCD4';
            toggleBtn.style.color = '#fff';
            toggleBtn.style.width = '36px';
            toggleBtn.style.height = '36px';
            toggleBtn.style.borderRadius = '50%';
            toggleBtn.style.display = 'flex';
            toggleBtn.style.alignItems = 'center';
            toggleBtn.style.justifyContent = 'center';
            toggleBtn.style.cursor = 'pointer';
            toggleBtn.style.boxShadow = '0 2px 6px rgba(0,0,0,0.3)';
            toggleBtn.title = 'Show Alert Density Legend';

            const legendBox = document.createElement('div');
            legendBox.style.background = 'white';
            legendBox.style.padding = '10px';
            legendBox.style.marginTop = '8px';
            legendBox.style.borderRadius = '8px';
            legendBox.style.boxShadow = '0 0 6px rgba(0,0,0,0.12)';
            legendBox.style.fontSize = '13px';
            legendBox.style.display = 'none';
            legendBox.style.minWidth = '160px';

            legendBox.innerHTML = `
                <strong style="display:block;margin-bottom:6px;">Alert Density</strong>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                    <span style="background:#4CAF50;width:18px;height:18px;border-radius:50%;display:inline-block"></span>
                    <span>1–4 alerts</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                    <span style="background:#FFA726;width:18px;height:18px;border-radius:50%;display:inline-block"></span>
                    <span>5–9 alerts</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px">
                    <span style="background:#EF5350;width:18px;height:18px;border-radius:50%;display:inline-block"></span>
                    <span>10+ alerts</span>
                </div>
            `;

            toggleBtn.addEventListener('click', () => {
                const visible = legendBox.style.display === 'block';
                legendBox.style.display = visible ? 'none' : 'block';
            });

            legendWrapper.appendChild(toggleBtn);
            legendWrapper.appendChild(legendBox);

            hotMap.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(legendWrapper);
        }
    </script>

    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places&callback=initHotZonesMap"></script>

    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            const $form = $('#reportTowForm');
            const $submitButton = $form.find('button[type="submit"]');
            const $errorDiv = $('#reportErrors');

            $form.on('submit', function(e) {
                e.preventDefault();

                $errorDiv.addClass('d-none').empty();
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
                $submitButton.prop('disabled', true).text('Submitting...');

                const formData = new FormData(this);

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message || 'Your activity has been reported.',
                                timer: 2500,
                                showConfirmButton: false
                            });
                        } else {
                            alert(response.message || 'Report Submitted Successfully!');
                        }

                        $('#reportTowModal').modal('hide');
                        $form[0].reset();
                        $submitButton.prop('disabled', false).text('Submit Report');
                    },

                    error: function(jqXHR) {
                        $submitButton.prop('disabled', false).text('Submit Report');

                        if (jqXHR.status === 422 && jqXHR.responseJSON && jqXHR.responseJSON.errors) {
                            const errors = jqXHR.responseJSON.errors;
                            let errorHtml = '<ul>';

                            $.each(errors, function(key, value) {
                                errorHtml += '<li>' + value[0] + '</li>';

                                const $input = $form.find(`[name="${key}"]`);

                                if ($input.length) {
                                    $input.addClass('is-invalid');

                                    if ($input.closest('.input-group').length) {
                                        $input.closest('.input-group').after(`<div class="invalid-feedback d-block">${value[0]}</div>`);
                                    } else if ($input.is('select') || $input.is('input[type="file"]')) {
                                        $input.after(`<div class="invalid-feedback d-block">${value[0]}</div>`);
                                    } else {
                                        $input.after(`<div class="invalid-feedback">${value[0]}</div>`);
                                    }
                                }
                            });

                            errorHtml += '</ul>';
                            $errorDiv.html(errorHtml).removeClass('d-none');

                            $('#reportTowModal .modal-body').animate({
                                scrollTop: $errorDiv.offset().top - $('#reportTowModal .modal-body').offset().top + $('#reportTowModal .modal-body').scrollTop() - 20
                            }, 500);

                        } else {
                            $errorDiv.html('An unexpected error occurred. Please try again.').removeClass('d-none');
                        }
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#reportTowModal').on('shown.bs.modal', function() {
                if (!$('#reportUpload').hasClass('dropify-initialized')) {
                    $('#reportUpload').dropify({messages: {'default': ''}});
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#lookupCity').on('change', function() {
                const selected = $(this).find(':selected');
                const url = selected.data('url');
                const name = selected.data('button-text');
                const tips = selected.data('tips');

                if (name) {
                    $('#lookupBtnName').text(name);
                }
                
                if (url) {
                    $('#lookupInfo').removeClass('d-none');
                    $('#cityName').text(name);
                    $('#lookupGoBtn').attr('href', url);

                    const tipsList = $('#otherWaysList');
                    tipsList.empty();

                    if (Array.isArray(tips) && tips.length > 0) {
                        $('#otherWaysCard').removeClass('d-none');
                        tips.forEach(tip => {
                            tipsList.append(`<li>${tip}</li>`);
                        });
                    } else {
                        $('#otherWaysCard').addClass('d-none');
                    }
                } else {
                    $('#lookupInfo').addClass('d-none');
                }
            });

            $('.openLookupModal').click(function() {
                const cityCode = $(this).data('city');
                $('#lookupCity').val(cityCode).trigger('change');
                $('#lookupModal').modal('show');
            });
        });
    </script>
    <script>
      
    </script>
@endsection