@extends('front.layouts.front')
@section('title', 'Alert Details')

@section('content')
<section class="py-5 hero-bg-color">
    <div class="container py-4">
        <div class="card shadow-lg border-0 radius-20">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold text-info">
                        <i class="fas fa-exclamation-triangle me-2"></i> Alert Details
                    </h4>
                    <span class="badge px-3 py-2 fs-6
                        @if($alert->status == 'verified') bg-success
                        @elseif($alert->status == 'pending') bg-warning text-dark
                        @elseif($alert->status == 'rejected') bg-danger
                        @else bg-secondary
                        @endif
                    ">
                        {{ ucfirst($alert->status ?? 'Unknown') }}
                    </span>
                </div>
                <hr>

                <div class="row g-4">
                    <!-- Left: Alert Information -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light">
                            <p><strong>📢 Type:</strong> {{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}</p>
                            <p><strong>🗓 Date:</strong> {{ \Carbon\Carbon::parse($alert->date)->format('d M Y') }}</p>
                            <p><strong>📍 Location:</strong> {{ $alert->location ?? 'Not Available' }}</p>
                            <p><strong>🌐 Coordinates:</strong> {{ $alert->latitude }}, {{ $alert->longitude }}</p>
                            <hr>
                            <p><strong>👍 Upvotes:</strong> <span class="text-success fw-bold">{{ $alert->upvotes_count }}</span></p>
                            <p><strong>👎 Downvotes:</strong> <span class="text-danger fw-bold">{{ $alert->downvotes_count }}</span></p>
                            <hr>
                            <p><strong>💬 Comments:</strong></p>
                            <p class="border p-2 rounded bg-white small">
                                {{ $alert->comments ?? 'No comments added.' }}
                            </p>

                            @if (!empty($alert->image_path))
                                <div class="mt-3">
                                    <strong>🖼 Image:</strong><br>
                                    <img src="{{ $alert->image_path }}" alt="Alert Image"
                                         class="img-fluid rounded shadow-sm zoomable-image mt-2"
                                         style="max-width: 100%; height: auto; cursor: pointer;">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Map and Actions -->
                    <div class="col-md-6">
                        <div id="alertMap" class="rounded shadow-sm" style="height: 350px;"></div>

                        <div class="text-center mt-4">
                            <a href="https://www.google.com/maps?q={{ $alert->latitude }},{{ $alert->longitude }}"
                               target="_blank" class="btn btn-outline-info radius-10 fw-semibold">
                                <i class="fas fa-directions me-1"></i> Get Directions
                            </a>

                            @if ($alert->user_id != auth()->id())
                                <form action="{{ route('verifications.submit') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="alert_id" value="{{ $alert->id }}">
                                    <input type="hidden" name="vote_type" value="upvote">
                                    <button type="submit" class="btn btn-success btn-sm ms-2">
                                        👍 Up Vote
                                    </button>
                                </form>

                                <form action="{{ route('verifications.submit') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="alert_id" value="{{ $alert->id }}">
                                    <input type="hidden" name="vote_type" value="downvote">
                                    <button type="submit" class="btn btn-danger btn-sm ms-2">
                                        👎 Reject
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('alerts.index') }}" class="btn btn-secondary radius-10">
                        <i class="fas fa-arrow-left me-1"></i> Back to Alerts
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ✅ Image Zoom Modal -->
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageZoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                data-bs-dismiss="modal"></button>
            <div class="modal-body p-0 text-center">
                <img id="zoomedImage" src="" alt="Zoomed Image" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places"></script>
<script>
    function initAlertMap() {
        const alertLocation = {
            lat: parseFloat("{{ $alert->latitude ?? 0 }}"),
            lng: parseFloat("{{ $alert->longitude ?? 0 }}")
        };

        const map = new google.maps.Map(document.getElementById("alertMap"), {
            zoom: 15,
            center: alertLocation,
        });

        new google.maps.Marker({
            position: alertLocation,
            map: map,
            title: "{{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}",
            icon: { url: "https://maps.google.com/mapfiles/ms/icons/red-dot.png" }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        initAlertMap();

        const zoomable = document.querySelector(".zoomable-image");
        const modal = new bootstrap.Modal(document.getElementById("imageZoomModal"));
        const zoomedImage = document.getElementById("zoomedImage");

        if (zoomable) {
            zoomable.addEventListener("click", function() {
                zoomedImage.src = this.src;
                modal.show();
            });
        }
    });
</script>
@endsection
