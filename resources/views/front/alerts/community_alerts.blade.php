@extends('front.layouts.front')

@section('title', 'Community Alerts')

@section('styles')
<style>
    .alert-card {
        transition: all 0.2s ease-in-out;
        cursor: pointer;
    }

    .alert-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .status-badge {
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
    }

    .status-verified {
        background-color: #d6f5d6;
        color: #28a745;
    }

    .status-review {
        background-color: #ffedcc;
        color: #ff9900;
    }

    .map-container {
        height: 400px;
        border-radius: 15px;
        overflow: hidden;
    }

    .vote-stats {
        background: #f9f9f9;
        border-radius: 10px;
        padding: 6px 10px;
        display: flex;
        justify-content: center;
        gap: 15px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #555;
    }

    .vote-stats i {
        font-size: 1rem;
    }

    .vote-up {
        color: #28a745;
    }

    .vote-down {
        color: #dc3545;
    }
</style>
@endsection

@section('content')
<section class="community-alerts py-5 hero-bg-color">
    <div class="container">
        <h1 class="fw-bold text-center mb-1">Community Alerts</h1>
        <p class="text-muted text-center mb-5 lead mx-auto">Verified alerts reported in your community</p>

        <!-- 🔍 Search -->
        <div class="row justify-content-center mb-5">
            <div class="col-12 col-lg-8">
                <div class="input-group">
                    <input type="text" class="form-control alert-search-input" placeholder="Search by type or location..." id="searchInput">
                    <button class="btn filter-btn" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 🗺 Map -->
        <div id="communityMap" class="map-container mb-5"></div>

        <!-- ⚠️ Alerts List -->
        <div class="row g-4" id="alertList">
            @foreach($alerts as $alert)
            <div class="col-md-6 col-lg-4">
                <div class="card alert-card p-3 shadow-sm border-0 radius-15">
                    <h5 class="fw-bold text-info mb-2">{{ ucfirst($alert->alert_type) }}</h5>
                    <p class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $alert->location ?? 'N/A' }}</p>
                    <p class="text-muted small mb-2"><i class="fas fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($alert->date)->format('d M Y, h:i A') }}</p>
                    
                    <span class="status-badge {{ $alert->status === 'verified' ? 'status-verified' : 'status-review' }}">
                        {{ ucfirst($alert->status) }}
                    </span>

                    @if($alert->image_path)
                    <div class="mt-3">
                        <img src="{{ $alert->image_path }}" alt="Alert Image" class="img-fluid rounded" style="max-height: 150px; object-fit: cover;">
                    </div>
                    @endif

                    <!-- 🟢 Upvote / 🔴 Downvote Counts -->
                    <div class="vote-stats mt-3">
                        <div><i class="fas fa-thumbs-up vote-up me-1"></i> {{ $alert->upvotes_count ?? 0 }}</div>
                        <div><i class="fas fa-thumbs-down vote-down me-1"></i> {{ $alert->downvotes_count ?? 0 }}</div>
                    </div>

                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('alerts.show', $alert->id) }}" class="btn btn-outline-info btn-sm radius-10">
                            <i class="fas fa-eye me-1"></i> View
                        </a>
                        <a href="https://www.google.com/maps?q={{ $alert->latitude }},{{ $alert->longitude }}" target="_blank" class="btn btn-outline-secondary btn-sm radius-10">
                            <i class="fas fa-directions me-1"></i> Directions
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- 📄 Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $alerts->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>
@endsection

@section('scripts')
<!-- ✅ Google Maps JS -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}"></script>

<script>
    let map;

    function initCommunityMap() {
        map = new google.maps.Map(document.getElementById("communityMap"), {
            zoom: 6,
            center: { lat: 30.3753, lng: 69.3451 }, // default Pakistan
        });

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((pos) => {
                const userLoc = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                map.setCenter(userLoc);
                map.setZoom(11);
                fetchNearbyAlerts(userLoc.lat, userLoc.lng);
            }, () => {
                fetchNearbyAlerts(30.3753, 69.3451);
            });
        } else {
            fetchNearbyAlerts(30.3753, 69.3451);
        }
    }

    function fetchNearbyAlerts(lat, lng) {
        fetch(`/api/mapList?latitude=${lat}&longitude=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.alerts) {
                    data.alerts.forEach(alert => {
                        new google.maps.Marker({
                            position: { lat: parseFloat(alert.latitude), lng: parseFloat(alert.longitude) },
                            map,
                            title: alert.alert_type,
                            icon: "https://maps.google.com/mapfiles/ms/icons/red-dot.png"
                        });
                    });
                }
            })
            .catch(console.error);
    }

    document.addEventListener("DOMContentLoaded", initCommunityMap);
</script>
@endsection
