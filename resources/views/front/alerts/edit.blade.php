@extends('front.layouts.front')

@section('title', 'Edit Alert')

@section('styles')
    <style>
        .form-section {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 10px;
            height: 50px;
            border: 1px solid #ccc;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .btn-submit {
            background-color: #0cd2dd;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px 40px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background-color: #09b8c3;
        }

        .hero-bg-color {
            background-color: #f1fbfc;
        }

        #map {
            height: 300px;
            border-radius: 15px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }}" />
@endsection

@section('content')
    <section class="py-5 hero-bg-color">
        <div class="container">
            <h1 class="fw-bold text-center mb-1">Edit Alert</h1>
            <p class="text-muted text-center mb-5 lead mx-auto">Update your tow report details below.</p>

            <div class="form-section mx-auto col-12 col-md-10 col-lg-8">
                <form action="{{ route('alerts.update', $alert->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <!-- Type -->
                        <div class="col-md-6">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="alert_type" class="form-select" required>
                                <option disabled>Select Type...</option>
                                <option value="tow_truck_seen"
                                    {{ $alert->alert_type == 'tow_truck_seen' ? 'selected' : '' }}>Tow Truck Seen</option>
                                <option value="car_being_towed"
                                    {{ $alert->alert_type == 'car_being_towed' ? 'selected' : '' }}>Car Being Towed</option>
                                <option value="signage_posted"
                                    {{ $alert->alert_type == 'signage_posted' ? 'selected' : '' }}>Signage Posted</option>
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control"
                                value="{{ $alert->date ? \Carbon\Carbon::parse($alert->date)->format('Y-m-d') : now()->format('Y-m-d') }}">
                        </div>

                        <!-- Map -->
                        <div class="col-12">
                            <label class="form-label">Location</label>
                            <input type="text" id="locationInput" class="form-control mb-3"
                                placeholder="Search or click on map" value="{{ $alert->location }}">
                            <div id="map"></div>
                        </div>

                        <input type="hidden" id="latitude" name="latitude" value="{{ $alert->latitude }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ $alert->longitude }}">

                        <!-- Comments -->
                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <textarea name="comments" class="form-control" rows="3" placeholder="Type comments...">{{ $alert->comments }}</textarea>
                        </div>

                        <!-- Image -->
                        <div class="col-12">
                            <label class="form-label">Upload Image</label>

                            {{-- @if (!empty($alert->image_path))
                                <div class="mb-2">
                                    <img src="{{ $alert->image_path }}" alt="Alert Image" class="img-fluid rounded border"
                                        width="150">
                                </div>
                            @endif --}}

                            <input type="file" id="reportUploadEdit" name="image"  accept="image/*" data-default-file="{{ $alert->image_path }}" >
                        </div>


                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-submit">Update Alert</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places">
    </script>
    <script>
        let map, marker, geocoder, autocomplete;

        function initMap() {
            const lat = parseFloat("{{ $alert->latitude ?? 40.7128 }}");
            const lng = parseFloat("{{ $alert->longitude ?? -74.006 }}");
            const position = {
                lat,
                lng
            };

            map = new google.maps.Map(document.getElementById("map"), {
                center: position,
                zoom: 14,
            });

            geocoder = new google.maps.Geocoder();

            marker = new google.maps.Marker({
                position,
                map,
                draggable: true,
            });

            // Autocomplete
            const input = document.getElementById("locationInput");
            autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['geocode'],
                fields: ["geometry", "formatted_address"]
            });

            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) return;

                const loc = place.geometry.location;
                map.panTo(loc);
                marker.setPosition(loc);
                document.getElementById("latitude").value = loc.lat();
                document.getElementById("longitude").value = loc.lng();
            });

            // Click on map
            map.addListener("click", (e) => updateLocation(e.latLng));

            // Drag marker
            marker.addListener("dragend", (e) => updateLocation(e.latLng));
        }

        function updateLocation(latLng) {
            const lat = latLng.lat();
            const lng = latLng.lng();
            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;

            geocoder.geocode({
                location: latLng
            }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById("locationInput").value = results[0].formatted_address;
                }
            });
        }

        document.addEventListener("DOMContentLoaded", initMap);
    </script>
    <script>
        $(document).ready(function() {
            $('#reportUploadEdit').dropify({
                messages: {
                    'default': ''
                }
            });
        });
    </script>
@endsection
