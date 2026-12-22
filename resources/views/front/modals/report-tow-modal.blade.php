<div class="modal fade" id="reportTowModal" tabindex="-1" aria-labelledby="reportTowModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content report-tow-modal-content">
            <!-- Close Button (Top Right) -->
            <button type="button" class="btn-close report-tow-close-btn" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- Body -->
            <div class="modal-body report-tow-modal-body">
                <!-- Title -->
                <h2 class="report-tow-title text-center mb-4">Report Tow Activity</h2>

                <form id="reportTowForm" action="{{ route('alerts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Map Section -->
                    <div class="report-tow-map-container mb-4">
                        <div id="map" style="height: 280px; border-radius: 20px; overflow: hidden;"></div>
                    </div>

                    <!-- Type and Location Row -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="reportType" class="report-tow-label">Type</label>
                            <select class="form-select report-tow-input report-tow-select" id="reportType" name="alert_type">
                                <option selected disabled>Select Type</option>
                                <option value="tow_truck_seen">Tow Truck Seen</option>
                                <option value="car_being_towed">Car Being Towed</option>
                                <option value="signage_posted">Signage Posted</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="locationInput" class="report-tow-label">Location</label>
                            <div class="report-tow-location-group">
                                <input type="text" class="form-control report-tow-input" id="locationInput"
                                    placeholder="Choose on Map" aria-label="Location" />
                                <span class="report-tow-location-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Date Field (keeping for backend) -->
                    <input type="hidden" id="reportDate" name="date" value="{{ now()->format('Y-m-d') }}" />

                    <!-- Hidden fields for coordinates -->
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <!-- Comments Section -->
                    <div class="mb-4">
                        <label for="reportComments" class="report-tow-label">Comments</label>
                        <textarea class="form-control report-tow-input report-tow-textarea" id="reportComments" 
                            name="comments" rows="3" placeholder="Write Comments"></textarea>
                    </div>

                    <!-- Upload Image Section -->
                    <div class="mb-4">
                        <label for="reportUpload" class="report-tow-label">Upload Image</label>
                        <div class="report-tow-upload-area">
                            <input type="file" id="reportUpload" name="image" class="d-none" 
                                accept="image/jpeg,image/jpg,image/png" />
                            <label for="reportUpload" class="report-tow-upload-label">
                                <i class="fas fa-cloud-upload-alt report-tow-upload-icon"></i>
                                <span class="report-tow-upload-text d-block mt-2">Click to upload image</span>
                            </label>
                            <div id="imagePreview" class="report-tow-image-preview mt-3 d-none">
                                <img id="previewImg" src="" alt="Preview" class="img-fluid rounded">
                                <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImage">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Error Messages -->
                    <div id="reportErrors" class="alert alert-danger d-none mb-4"></div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="btn report-tow-submit-btn">
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>