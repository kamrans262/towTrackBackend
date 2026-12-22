@extends('front.layouts.front')

@section('title', 'Home - Settings')

@section('styles')
    <style>
        /* Settings Page Styling - Figma Design Match */
        
        /* Page Background */
        .settings-page-wrapper {
          margin-top: 50px;
            background-color: #FFFFFF;
            min-height: 100vh;
            padding-top: 120px;
            padding-bottom: 80px;
        }

        /* Account Security Section */
        .account-security-container {
            background-color: #D4F4F8;
            border-radius: 30px;
            padding: 50px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 60px;
        }

        .section-heading {
            font-size: 2.25rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 12px;
            text-align: center;
        }

        .section-subtitle {
            font-size: 1rem;
            color: #6C757D;
            text-align: center;
            margin-bottom: 40px;
        }

        /* Setting Cards */
        .setting-card {
            background-color: #FFFFFF;
            border: 1px solid #E8F0F2;
            border-radius: 70px;
            padding: 24px 28px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .setting-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .setting-card:last-child {
            margin-bottom: 0;
        }

        /* Icon Circles */
        .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: 20px;
        }

        .icon-circle-blue {
            background-color: #E0F7FA;
        }

        .icon-circle-green {
            background-color: #E8F5E9;
        }

        .icon-circle-red {
            background-color: #FFEBEE;
        }

        .icon-circle i {
            font-size: 1.5rem;
        }

        .icon-circle-blue i {
            color: #00BCD4;
        }

        .icon-circle-green i {
            color: #4CAF50;
        }

        .icon-circle-red i {
            color: #EF5350;
        }

        /* Setting Content */
        .setting-content h5 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 4px;
        }

        .setting-content p {
            font-size: 0.9rem;
            color: #78909C;
            margin-bottom: 0;
        }

        /* Action Buttons */
        .btn-change {
            background-color: transparent;
            border: 2px solid #00BCD4;
            color: #00BCD4;
            border-radius: 25px;
            padding: 10px 30px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-change:hover {
            background-color: #00BCD4;
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .btn-manage {
            background-color: transparent;
            border: 2px solid #4CAF50;
            color: #4CAF50;
            border-radius: 25px;
            padding: 10px 30px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-manage:hover {
            background-color: #4CAF50;
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: transparent;
            border: 2px solid #EF5350;
            color: #EF5350;
            border-radius: 25px;
            padding: 10px 30px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background-color: #EF5350;
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        /* Newsletter Section */
        .newsletter-section-settings {
            background-color: #D4F4F8;
            border-radius: 30px;
            padding: 50px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .newsletter-heading-settings {
            font-size: 2rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 30px;
            line-height: 1.3;
        }

        /* Newsletter Form */
        .newsletter-form-settings {
            background-color: #FFFFFF;
            border-radius: 50px;
            padding: 8px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            max-width: 500px;
        }

        .newsletter-input-settings {
            border: none;
            background: transparent;
            padding: 12px 20px;
            font-size: 0.95rem;
            color: #2C3E50;
            flex: 1;
            outline: none;
        }

        .newsletter-input-settings::placeholder {
            color: #B0BEC5;
        }

        .newsletter-btn-settings {
            background-color: #FFD700;
            color: #2C3E50;
            border: none;
            border-radius: 50px;
            padding: 12px 32px;
            font-size: 0.95rem;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .newsletter-btn-settings:hover {
            background-color: #FFED4E;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
        }

        /* Newsletter Illustration */
        .newsletter-illustration-settings {
            max-width: 400px;
            height: auto;
        }

        /* Payment Methods Section */
        .payment-methods-section {
            background-color: #D4F4F8;
            border-radius: 30px;
            padding: 50px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-top: 60px;
        }

        /* Progress Section */
        .payout-progress-wrapper {
            background-color: #F8F9FA;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
        }

        .progress-heading {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 8px;
        }

        .progress-subtext {
            font-size: 0.9rem;
            color: #78909C;
            margin-bottom: 20px;
        }

        .custom-progress {
            height: 12px;
            border-radius: 10px;
            background-color: #E9ECEF;
            margin-bottom: 15px;
        }

        .custom-progress .progress-bar {
            border-radius: 10px;
            background-color: #00BCD4;
        }

        .payout-badge {
            background-color: #FFF3CD;
            color: #856404;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-request-payout {
            background-color: #4CAF50;
            color: #FFFFFF;
            border: none;
            border-radius: 25px;
            padding: 12px 32px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-request-payout:hover {
            background-color: #45A049;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        /* Table Styling */
        .payment-methods-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .payment-methods-table thead th {
            background-color: #F8F9FA;
            color: #2C3E50;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 16px 20px;
            border: none;
        }

        .payment-methods-table thead th:first-child {
            border-top-left-radius: 12px;
        }

        .payment-methods-table thead th:last-child {
            border-top-right-radius: 12px;
        }

        .payment-methods-table tbody td {
            padding: 16px 20px;
            color: #5A6C7D;
            font-size: 0.95rem;
            border-bottom: 1px solid #F0F0F0;
        }

        .payment-methods-table tbody tr:last-child td {
            border-bottom: none;
        }

        .btn-view-details {
            background-color: transparent;
            border: 1px solid #00BCD4;
            color: #00BCD4;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-view-details:hover {
            background-color: #00BCD4;
            color: #FFFFFF;
        }

        /* Modal Styling */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid #F0F0F0;
            padding: 24px 30px;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2C3E50;
        }

        .modal-body {
            padding: 30px;
        }

        #detailsTable th {
            color: #78909C;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            padding: 12px 0;
            width: 40%;
        }

        #detailsTable td {
            color: #2C3E50;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 12px 0;
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .settings-page-wrapper {
                padding-top: 100px;
                padding-bottom: 60px;
            }

            .account-security-container,
            .payment-methods-section,
            .newsletter-section-settings {
                padding: 40px 30px;
                border-radius: 24px;
            }

            .section-heading {
                font-size: 1.85rem;
            }

            .newsletter-heading-settings {
                font-size: 1.65rem;
            }

            .newsletter-illustration-settings {
                max-width: 300px;
                margin-top: 30px;
            }
        }

        @media (max-width: 768px) {
            .settings-page-wrapper {
                padding-top: 80px;
                padding-bottom: 50px;
            }

            .account-security-container,
            .payment-methods-section,
            .newsletter-section-settings {
                padding: 30px 20px;
                border-radius: 20px;
            }

            .section-heading {
                font-size: 1.65rem;
            }

            .section-subtitle {
                font-size: 0.9rem;
            }

            .setting-card {
                padding: 20px;
                border-radius: 16px;
            }

            .icon-circle {
                width: 50px;
                height: 50px;
                margin-right: 15px;
            }

            .icon-circle i {
                font-size: 1.3rem;
            }

            .setting-content h5 {
                font-size: 1rem;
            }

            .setting-content p {
                font-size: 0.85rem;
            }

            .btn-change,
            .btn-manage,
            .btn-delete {
                padding: 8px 24px;
                font-size: 0.9rem;
            }

            .newsletter-heading-settings {
                font-size: 1.5rem;
            }

            .newsletter-form-settings {
                flex-direction: column;
                padding: 12px;
                max-width: 100%;
            }

            .newsletter-input-settings {
                width: 100%;
                text-align: center;
                margin-bottom: 8px;
            }

            .newsletter-btn-settings {
                width: 100%;
            }

            .newsletter-illustration-settings {
                max-width: 250px;
            }

            .payout-progress-wrapper {
                padding: 20px;
            }

            .payment-methods-table {
                font-size: 0.85rem;
            }

            .payment-methods-table thead {
                display: none;
            }

            .payment-methods-table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #E8F0F2;
                border-radius: 12px;
                padding: 15px;
            }

            .payment-methods-table tbody td {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #F0F0F0;
            }

            .payment-methods-table tbody td:last-child {
                border-bottom: none;
            }

            .payment-methods-table tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #78909C;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .setting-card {
                flex-direction: column;
                text-align: center;
            }

            .icon-circle {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .btn-change,
            .btn-manage,
            .btn-delete {
                width: 100%;
                margin-top: 15px;
            }

            .newsletter-heading-settings {
                font-size: 1.35rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="settings-page-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    
                    <!-- Account Security Section -->
                    <div class="account-security-container">
                        <h1 class="section-heading">Account Security</h1>
                        <p class="section-subtitle">Manage your password and account access</p>

                        <!-- Change Password Card -->
                        <div class="setting-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle icon-circle-blue">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div class="setting-content">
                                    <h5>Change Password</h5>
                                    <p>Update your account password</p>
                                </div>
                            </div>
                            <a href="{{ route('profile.change-password') }}" class="btn btn-change">Change</a>
                        </div>

                        <!-- Email & Phone Card -->
                        <div class="setting-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle icon-circle-green">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="setting-content">
                                    <h5>Email & Phone</h5>
                                    <p>Manage your contact information</p>
                                </div>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="btn btn-manage">Manage</a>
                        </div>

                        <!-- Delete Account Card -->
                        <div class="setting-card">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle icon-circle-red">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                                <div class="setting-content">
                                    <h5>Delete Account</h5>
                                    <p>Permanently delete your account and data</p>
                                </div>
                            </div>
                            <button type="button" class="btn btn-delete" onclick="confirmDeleteProfile()">
                                Delete
                            </button>
                        </div>
                    </div>

                    <!-- Payment Methods Section -->
                    <div class="payment-methods-section">
                        <h2 class="section-heading">Payment Methods</h2>
                        <p class="section-subtitle">Manage Your Saved Payment Methods</p>

                        @php
                            $goalAmount = 10;
                            $progressPercent = min(($cycleEarning / $goalAmount) * 100, 100);
                            $eligible = $cycleEarning >= $goalAmount;
                        @endphp

                        <!-- Payout Progress -->
                        <div class="payout-progress-wrapper">
                            <h5 class="progress-heading">
                                You are currently
                                <span style="color: #00BCD4;">{{ $rank ? "#{$rank}" : 'unranked' }}</span>
                                to earn the ${{ $goalAmount }} payout!
                            </h5>
                            <p class="progress-subtext">
                                Remember, only the first <strong>50 users</strong> are eligible.
                            </p>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold" style="color: #2C3E50;">$0</span>
                                <span class="fw-bold" style="color: #2C3E50;">${{ $goalAmount }}</span>
                            </div>

                            <div class="progress custom-progress" role="progressbar">
                                <div class="progress-bar" style="width: {{ $progressPercent }}%">
                                    {{ number_format($progressPercent, 0) }}%
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                @if ($eligible)
                                    <div class="payout-badge">
                                        <i class="fas fa-crown" style="color: #FFD700;"></i>
                                        <span>You've reached ${{ $goalAmount }}! Choose your payout method.</span>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('dashboard.methods') }}" class="btn btn-request-payout">
                                            Request Payout
                                        </a>
                                    </div>
                                @else
                                    <div class="payout-badge">
                                        <i class="fas fa-hourglass-half" style="color: #00BCD4;"></i>
                                        <span>You've earned ${{ number_format($cycleEarning, 2) }} so far — keep going!</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Methods Table -->
                        <table class="payment-methods-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Method</th>
                                    <th>Last Used</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payoutMethods as $methodId => $requests)
                                    @php
                                        $latest = $requests->first();
                                        $details = json_decode($latest->payout_details, true);
                                    @endphp
                                    <tr>
                                        <td data-label="#">{{ $loop->iteration }}</td>
                                        <td data-label="Method">{{ $latest->method->name ?? ucfirst($latest->payout_method) }}</td>
                                        <td data-label="Last Used">{{ $latest->created_at->format('d M, Y') }}</td>
                                        <td data-label="Details">
                                            <button class="btn btn-view-details view-details"
                                                data-details='@json($details)'
                                                data-method="{{ $latest->method->name ?? ucfirst($latest->payout_method) }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailsModal">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center" style="color: #78909C;">
                                            No payment methods found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Delete Profile Form (Hidden) -->
    <form id="deleteProfileForm" action="{{ route('profile.destroy') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    <!-- Payment Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">Payment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless" id="detailsTable"></table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Delete Profile Confirmation
        function confirmDeleteProfile() {
            Swal.fire({
                title: "Are you sure?",
                text: "Your account and all related data will be permanently deleted. This action cannot be undone.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                cancelButtonColor: "#78909C",
                confirmButtonText: "Yes, delete my account",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteProfileForm').submit();
                }
            });
        }

        // Payment Details Modal
        $(document).ready(function() {
            $('.view-details').on('click', function() {
                const method = $(this).data('method');
                const details = $(this).data('details');
                let html = '';

                if (details && typeof details === 'object') {
                    Object.entries(details).forEach(([key, value]) => {
                        if (value && key.toLowerCase() !== 'method_id') {
                            html += `<tr>
                                <th>${key.replace(/_/g, ' ').toUpperCase()}</th>
                                <td>${value}</td>
                            </tr>`;
                        }
                    });
                } else {
                    html = `<tr><td colspan="2" class="text-center" style="color: #78909C;">No details available</td></tr>`;
                }

                $('#detailsModalLabel').text(`${method} Details`);
                $('#detailsTable').html(html);
            });
        });

        // Newsletter Form Submission
        $('#newsletterForm').on('submit', function(e) {
            e.preventDefault();
            const email = $(this).find('input[type="email"]').val();
            
            // Add your newsletter subscription logic here
            $('#subscribe-msg').html('<div class="alert alert-success">Thank you for subscribing!</div>');
            $(this).find('input[type="email"]').val('');
            
            setTimeout(function() {
                $('#subscribe-msg').html('');
            }, 3000);
        });
    </script>
@endsection