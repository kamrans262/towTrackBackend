<div class="modal fade" id="lookupModal" tabindex="-1" aria-labelledby="lookupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content radius-20 border-0 shadow" style="background-color: #E8F8FA">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="lookupModalLabel">Who Towed My Car?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-4 text-center">
                    <h6 class="fw-semibold">Search Official Towed Car Database</h6>
                    <p class="text-muted small mb-3">Select your city to be redirected to the official towing website</p>

                    <select id="lookupCity" class="form-select w-75 mx-auto" style="border-radius: 30px; padding:18px">
                        <option value="">Select Your City</option>
                        @foreach($lookups as $lookup)
                            <option value="{{ $lookup['city_code'] }}"
                                    data-url="{{ $lookup['lookup_url'] }}"
                                    data-button-text="{{ $lookup['button_text'] }}"
                                     data-tips="{{ json_encode($lookup['tips']) }}">
                                {{ $lookup['city_name'] }} ({{ $lookup['city_code'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="lookupInfo" class="d-none">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Have this information ready:</h6>
                            <ul class="list-unstyled small">
                                <li>✅ License plate number (most reliable)</li>
                                <li>✅ Vehicle Identification Number (VIN)</li>
                                <li>✅ Vehicle Year, Make and Model</li>
                                <li>✅ Location where vehicle was towed from</li>
                                <li>✅ Approximate tow date</li>
                            </ul>
                            <a id="lookupGoBtn" href="#" target="_blank" class="btn btn-info w-100 mt-3">
                                <span id="lookupBtnName"></span>
                            </a>
                        </div>
                    </div>

                    <!-- Important Notes (common for all cities) -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-semibold text-warning mb-2">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> Important Notes
                            </h6>
                            <ul class="small mb-0 text-muted">
                                <li>Allow 2 hours from tow time for records to appear in the system.</li>
                                <li>Vehicles that have been released are not searchable.</li>
                                <li>At least one search parameter is required.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Other Quick Ways to Find Your Car (dynamic) -->
                    <div id="otherWaysCard" class="card border-0 shadow-sm bg-light mb-3 d-none">
                        <div class="card-body">
                            <h6 class="fw-semibold text-success mb-2">
                                <i class="fa-solid fa-phone me-1"></i> Other Quick Ways to Find Your Car
                            </h6>
                            <ul id="otherWaysList" class="small text-muted mb-0"></ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>