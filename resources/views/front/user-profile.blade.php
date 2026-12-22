@extends('front.layouts.front')

@section('title', 'Home - Our Services')

@section('styles')

@endsection

@section('content')
    <section class="profile-main py-2 d-flex justify-content-center align-items-start hero-bg-color">
        <div class="container" style="margin-top: 100px">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-7 profile-box p-4 p-md-5 text-center">

                    <div class="avatar-container mx-auto mb-2">
                        <img src="{{ $user->avatar ?? asset('frontend/images/home/avatar.svg') }}" alt="{{ $user->name }}"
                            class="profile-avatar img-fluid rounded-circle shadow-sm">
                    </div>

                    <h2 class="fw-bold mb-1 text-dark">{{ $user->name ?? '' }}</h2>
                    <p class="text-muted mb-0 fs-20">{{ $user->email ?? '' }}</p>
                    <p class="text-muted small mb-4 fs-20 text-light-black">Member Since
                        {{ date('Y', strtotime($user->created_at)) }}</p>

                    <div class="d-flex justify-content-center gap-3 mb-5">
                        <a href="{{ route('profile.edit') }}" class="btn bg-white border-info text-color-info px-5">Edit
                            Profile</a>
                        <a href="{{ route('profile.change-password') }}" class="btn bg-info text-white px-3">Change
                            Password</a>
                    </div>

                    <div class="community-badge-card p-3 mx-auto radius-10 text-start">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <img src="{{ asset('frontend') }}/images/icons/thumb-up-medal.svg" alt="Badge"
                                    class="badge-icon me-3">
                            </div>
                            @php
                                $verifiedCount = $user->total_verified_count ?? 0;

                                if ($verifiedCount >= 60) {
                                    $levelText = 'Community Hero';
                                    $helpedVerify = '60+';
                                } elseif ($verifiedCount >= 30) {
                                    $levelText = 'Community Guardian';
                                    $helpedVerify = '30+';
                                } elseif ($verifiedCount >= 15) {
                                    $levelText = 'Community Advocate';
                                    $helpedVerify = '15+';
                                } elseif ($verifiedCount >= 10) {
                                    $levelText = 'Community Helper';
                                    $helpedVerify = '10+';
                                } elseif ($verifiedCount >= 5) {
                                    $levelText = 'Community Watcher';
                                    $helpedVerify = '5+';
                                } elseif ($verifiedCount >= 1) {
                                    $helpedVerify = '1+';
                                    $levelText = 'New WHIZ';
                                } else {
                                    $levelText = null;
                                    $helpedVerify = '0';
                                }
                            @endphp
                            <div class="col p-0">
                                <h5 class="fw-semibold mb-0">{{ $user->verified_level }}</h5>
                                <p class=" text-light-black text-muted mb-0">You've helped verify {{ $helpedVerify ?? 0 }}
                                    Community alerts</p>
                            </div>
                            <div class="col-auto">
                                <span class="badge badge-level-2 fw-bold px-4 py-2 radius-10">Level
                                    {{ $user->level ?? 0 }}</span>
                            </div>
                        </div>
                    </div>

                </div>
                @php
                    $goalAmount = 10; // USD Goal for payout
                    $progressPercent = min(($cycleEarning / $goalAmount) * 100, 100);
                    $eligible = $cycleEarning >= $goalAmount;
                @endphp
                <div class="col-12 col-md-8 col-lg-7">
                    <div class="payout-progress-wrapper mb-5 text-center">
                        <!-- Rank Info -->
                        <h5 class="fw-bold mb-2">
                            You are currently
                            <span class="text-primary">{{ $rank ? "#{$rank}" : 'unranked' }}</span>
                            to earn the ${{ $goalAmount }} payout!
                        </h5>
                        <p class="text-muted small mb-3">
                            Remember, only the first <strong>50 users</strong> are eligible.
                        </p>

                        <!-- Progress Bar -->
                        <div class="d-flex justify-content-between small text-dark fw-bold mb-2 mx-2">
                            <span>$0</span>
                            <span>${{ $goalAmount }}</span>
                        </div>

                        <div class="progress custom-progress mx-auto rounded-pill shadow-sm" role="progressbar"
                            aria-valuenow="{{ $cycleEarning }}" aria-valuemin="0" aria-valuemax="{{ $goalAmount }}">
                            <div class="progress-bar bg-info fw-bold" style="width: {{ $progressPercent }}%">
                                {{ number_format($progressPercent, 0) }}%
                            </div>
                        </div>

                        <!-- Badge / Indicator -->
                        <div class="payout-indicator mx-auto mt-3">
                            @if ($eligible)
                                <span class="badge bg-light text-dark fw-bold radius-10 p-3 shadow-sm">
                                    <i class="fas fa-crown me-1 text-warning"></i>
                                    You've reached ${{ $goalAmount }}! Choose your payout method.
                                </span>

                                <div class="mt-3">
                                    <a href="{{ route('dashboard.methods') }}" class="btn btn-success btn-sm fw-bold px-4">
                                        Request Payout
                                    </a>
                                </div>
                            @else
                                <span class="badge bg-light text-dark fw-bold radius-10 p-3 shadow-sm">
                                    <i class="fas fa-hourglass-half me-1 text-info"></i>
                                    You’ve earned ${{ number_format($cycleEarning, 2) }} so far — keep going!
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="dashboard-stats py-5">
        <div class="container">
            <div class="row g-4 justify-content-between">

                <div class="col-12 col-md-4 col-lg-3">
                    <a href="{{ route('alerts.index') }}" class="text-decoration-none">
                        <div class="stat-card text-center p-4 hero-bg-color radius-10 shadow-sm">
                            <img src="{{ asset('frontend') }}/images/icons/alert-blue.svg" alt="Alerts Icon"
                                class="stat-icon-lg mb-3">
                            <h3 class="mb-1 text-black fs-20">{{ $user->alerts_count ?? 0 }}</h3>
                            <p class="text-muted mb-0 fs-28 text-color-info fw-semibold">Alert Reported</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <a href="{{ route('alerts.verified') }}" class="text-decoration-none">
                        <div class="stat-card text-center p-4 hero-bg-color radius-10 shadow-sm">
                            <img src="{{ asset('frontend') }}/images/icons/verified-blue.svg" alt="Verified Icon"
                                class="stat-icon-lg mb-3">
                            <h3 class="mb-1 text-black fs-20">{{ $user->total_verified_count ?? 0 }}</h3>
                            <p class="text-muted mb-0 fs-28 text-color-info fw-semibold">Verified</p>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <a href="{{ route('vehicles.index') }}" class="text-decoration-none">
                        <div class="stat-card text-center p-4 hero-bg-color radius-10 shadow-sm">
                            <img src="{{ asset('frontend') }}/images/icons/car-blue.svg" alt="Car Registered Icon"
                                class="stat-icon-lg mb-3">
                            <h3 class="mb-1 text-black fs-20">{{ $user->vehicles_count ?? 0 }}</h3>
                            <p class="text-muted mb-0 fs-28 text-color-info fw-semibold">Car Registered</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- <section class="dashboard-reports py-4 hero-bg-color">
        <div class="container">

            <div class="row justify-content-center py-4 w-100">
                <div class="col-12 col-lg-12">
                    <ul class="nav nav-pills custom-tabs-wrapper w-100 bg-white p-2 radius-10 shadow-sm font-family-merriweather"
                        id="dashboardTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active tab-active fw-bold py-2 px-4 radius-10 text-light-black"
                                id="report-tab" data-bs-toggle="tab" data-bs-target="#report-content" type="button"
                                role="tab" aria-controls="report-content" aria-selected="true">
                                <i class="far fa-file-alt me-2"></i> Report
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-2 px-4 radius-10 text-light-black" id="saved-tab"
                                data-bs-toggle="tab" data-bs-target="#saved-content" type="button" role="tab"
                                aria-controls="saved-content" aria-selected="false">
                                <i class="far fa-bookmark me-2"></i> Saved Vehicle
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-2 px-4 radius-10 text-light-black" id="payment-tab"
                                data-bs-toggle="tab" data-bs-target="#payment-content" type="button" role="tab"
                                aria-controls="payment-content" aria-selected="false">
                                <i class="far fa-credit-card me-2"></i> Payment Method
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="report-content" role="tabpanel" aria-labelledby="report-tab">
                    <div class="row justify-content-center">
                        <div class="col-12 col-lg-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Recent Report</h4>
                                <a href="#" class="btn bg-info text-white btn-sm small px-4 py-2 fw-semibold"><i
                                        class="fas fa-plus me-1"></i> Add Report</a>
                            </div>

                            <div
                                class="report-item d-flex justify-content-between align-items-center p-3 mb-3 bg-white radius-10 shadow-sm text-light-black">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('frontend') }}/images/icons/report.svg" alt="Report Icon"
                                        class="report-icon me-3">
                                    <div>
                                        <span class="fw-bold d-block">Vehicle Inspection Report - Honda Civic</span>
                                        <span class="small text-muted">Generated on Dec 15, 2024</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge status-complete fw-bold me-3">Complete</span>
                                    <i class="fas fa-download text-color-info download-icon"></i>
                                </div>
                            </div>

                            <div
                                class="report-item d-flex justify-content-between align-items-center p-3 mb-4 bg-white radius-10 shadow-sm text-light-black">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('frontend') }}/images/icons/report.svg" alt="Report Icon"
                                        class="report-icon me-3">
                                    <div>
                                        <span class="fw-bold d-block">Vehicle Inspection Report - Honda Civic</span>
                                        <span class="small text-muted">Generated on Dec 15, 2024</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge status-complete fw-bold me-3">Complete</span>
                                    <i class="fas fa-download text-color-info download-icon"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="saved-content" role="tabpanel" aria-labelledby="saved-tab">
                    <div class="text-center p-5 text-muted">Saved Vehicles Content Here.</div>
                </div>

                <div class="tab-pane fade" id="payment-content" role="tabpanel" aria-labelledby="payment-tab">
                    <div class="text-center p-5 text-muted">Payment Method Content Here.</div>
                </div>
            </div>
        </div>
    </section> --}}
@endsection

@section('scripts')

@endsection
