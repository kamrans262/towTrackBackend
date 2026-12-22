@extends('front.layouts.front')

@section('title', 'Report Tow Activity')

@section('styles')
    <style>
        .hero-bg-color {
            background-color: #E6F7F8; 
            min-height: 100vh;
        }

        .form-section {
            background-color: #E6F7F8; 
            border-radius: 20px;
            padding: 30px;
        }

        .report-title {
            color: #1A3E4C;
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 25px;
        }

        .form-label {
            color: #1A3E4C;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Map styling - Important for visibility */
        #map {
            height: 250px;
            width: 100%;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .form-control, .form-select {
            border-radius: 30px;
            height: 55px;
            border: none;
            padding-left: 20px;
        }

        .upload-container {
            background-color: #fff;
            border-radius: 40px;
            padding: 10px;
        }

        .btn-submit {
            background-color: #1A3E4C;
            color: white;
            font-weight: 600;
            border-radius: 35px;
            padding: 15px;
            width: 100%;
            font-size: 1.2rem;
            border: none;
            margin-top: 20px;
        }

        /* Dropify custom look */
        .dropify-wrapper {
            border: none !important;
            height: 100px !important;
            background-color: transparent !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}" />
@endsection

@section('content')
    <section class="py-5 hero-bg-color">
        <div class="container">
            <div class="form-section mx-auto col-12 col-md-10 col-lg-8 text-center">
                <h1 class="report-title" style="margin-top: 60px">Report Tow Activity</h1>

                <form id="reportTowForm" action="{{ route('alerts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div id="map"></div>

                    <div class="row g-3 text-start">
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="alert_type" required>
                                <option selected disabled>Select Type</option>
                                <option value="tow_truck_seen">Tow Truck Seen</option>
                                <option value="car_being_towed">Car Being Towed</option>
                                <option value="signage_posted">Signage Posted</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="locationInput" placeholder="Choose on Map" style="border-radius: 30px 0 0 30px;">
                                <span class="input-group-text bg-white" style="border:none; border-radius: 0 30px 30px 0;"><i class="fas fa-map-marker-alt" style="color:#1A3E4C"></i></span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <input type="text" class="form-control" name="comments" placeholder="Write Comments">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Upload Image</label>
                            <div class="upload-container">
                                <input type="file" id="reportUploadNew" name="image" accept="image/*">
                            </div>
                        </div>

                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">
                        <input type="hidden" name="date" value="{{ now()->format('Y-m-d') }}">

                        <div class="col-12">
                            <button type="submit" class="btn btn-submit" id="submitBtn">
                                <span class="btn-text">Submit Report</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places"></script>

    <script>
        let map, marker, geocoder;

        function initMap() {
            const defaultLoc = { lat: 31.582, lng: 74.329 }; // Default: Lahore
            geocoder = new google.maps.Geocoder();

            map = new google.maps.Map(document.getElementById("map"), {
                center: defaultLoc,
                zoom: 13,
                disableDefaultUI: true // Figma ki tarah clean look ke liye
            });

            marker = new google.maps.Marker({
                position: defaultLoc,
                map: map,
                draggable: true
            });

            // Geolocation detect karna
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    const myLoc = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                    map.setCenter(myLoc);
                    marker.setPosition(myLoc);
                    updateFields(myLoc);
                });
            }

            map.addListener("click", (e) => {
                marker.setPosition(e.latLng);
                updateFields(e.latLng);
            });

            marker.addListener("dragend", (e) => {
                updateFields(e.latLng);
            });
        }

        function updateFields(latLng) {
            document.getElementById("latitude").value = latLng.lat();
            document.getElementById("longitude").value = latLng.lng();
            geocoder.geocode({ location: latLng }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById("locationInput").value = results[0].formatted_address;
                }
            });
        }

        window.onload = initMap;

        $(document).ready(function() {
            $('#reportUploadNew').dropify({
                messages: { 'default': '<i class="fas fa-cloud-upload-alt fa-3x" style="color:#1A3E4C"></i>' }
            });
        });
    </script>
@endsection