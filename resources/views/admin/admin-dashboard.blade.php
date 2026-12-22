@extends('layouts.admin')

@section('page-heading')
    @lang('front.Dashboard')
@endsection

@push('style')
    <style>
        .fw-bolder {
            font-weight: 600 !important;
        }

        .mb-0 {
            margin-bottom: 0 !important;
        }

        .avatar-icon.bg-light-primary {
            color: #7367f0 !important;
        }

        .avatar-icon {
            white-space: nowrap;
            background-color: #c3c3c3;
            border-radius: 50%;
            position: relative;
            cursor: pointer;
            color: #fff;
            display: inline-flex;
            font-size: 1rem;
            text-align: center;
            vertical-align: middle;
            font-weight: 600;
        }

        .avatar-icon .avatar-content {
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 0.857rem;
        }

        .cardd .card-head {
            position: relative;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .cardd {
            margin-bottom: 2rem;
            box-shadow: 0 4px 24px 0 rgba(34, 41, 47, 0.1);
            transition: all 0.3s ease-in-out, background 0s, color 0s, border-color 0s;
        }

        .cardd {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 0 solid rgba(34, 41, 47, 0.125);
            border-radius: 0.428rem;
        }

        .welcome-box {
            background-color: #6dd5c6;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-radius: 1rem;
        }

        .welcome-box img {
            width: 80px;
        }
    </style>
@endpush

@section('content')
    <div class="">
        <h3>Dashboard Stats</h3>
        @php($user = auth()->user())
        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <div class="welcome-box">
                    <div>
                        <h5>Welcome back,<br><strong>{{ $user->name }}!</strong></h5>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/512/2922/2922510.png" alt="User">
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card cardd">
                    <div class="card-header card-head">
                        <div>
                            <h2 class="fw-bolder mb-0">{{ $data['total_users'] }}</h2>
                            <p class="card-text">Total Users</p>
                        </div>
                        <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                            <div class="avatar-content">
                                <i class="bx bx-user"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card cardd">
                    <div class="card-header card-head">
                        <div>
                            <h2 class="fw-bolder mb-0">${{ number_format($data['wallet_balance_sum'], 2) }}</h2>
                            <p class="card-text">Total Wallet Balance</p>
                        </div>
                        <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                            <div class="avatar-content">
                                <i class="bx bx-wallet"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card cardd">
                    <div class="card-header card-head">
                        <div>
                            <h2 class="fw-bolder mb-0">{{ $data['total_alerts'] }}</h2>
                            <p class="card-text">Total Alerts</p>
                        </div>
                        <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                            <div class="avatar-content">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card cardd">
                    <div class="card-header card-head">
                        <div>
                            <h2 class="fw-bolder mb-0">{{ $data['verified_alerts'] }}</h2>
                            <p class="card-text">Verified Alerts</p>
                        </div>
                        <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                            <div class="avatar-content">
                                <i class="bx bx-user"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Monthly User Registrations</div>
                    <div class="card-body">
                        <div id="monthlyUsersChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Verified vs Non-Verified Alerts</div>
                    <div class="card-body">
                        <div id="verifiedUsersChart"></div>
                    </div>
                </div>
            </div>
        </div>



        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card cardd">
                    <div class="card-header card-head">
                        <h3>Payout Statistics</h3>
                    </div>
                </div>
            </div>
            @foreach ($data['payout_stats'] as $type => $total)
                <div class="col-md-3">
                    <div class="card cardd ">
                        <div class="card-header card-head">
                            <div>
                                <h2 class="fw-bolder mb-0">{{ $total }}</h2>
                                <p class="card-text">{{ Str::title(str_replace('_', ' ', ucfirst($type))) }}</p>
                            </div>
                            <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                                <div class="avatar-content">
                                    <i class="bx bx-line-chart"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">Wallet Balance Growth</div>
                    <div class="card-body">
                        <div id="walletGrowthChart"></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card cardd">
                    <div class="card-header card-head ">
                        <h3>Alerts by Type</h3>
                    </div>
                </div>
            </div>
            @foreach ($data['alerts_by_type'] as $type => $total)
                <div class="col-md-3">
                    <div class="card cardd">
                        <div class="card-header card-head">
                            <div>
                                <h2 class="fw-bolder mb-0">{{ $total }}</h2>
                                <p class="card-text">{{ Str::title(str_replace('_', ' ', ucfirst($type))) }}</p>
                            </div>
                            <div class="avatar-icon bg-light-primary p-50 m-0" data-url="">
                                <div class="avatar-content">
                                    <i class="bx bx-user"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Top Wallet Users --}}
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">Top 5 Wallet Users</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Wallet Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['top_wallet_users'] as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>${{ number_format($user->wallet_balance, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header fw-bold">Vehicles by Make</div>
                    <div class="card-body">
                        <div class="row">
                            @foreach ($data['vehicle_stats']['by_make'] as $make => $count)
                                <div class="col-6 mb-2">
                                    <div class="d-flex justify-content-between align-items-center border rounded p-2">
                                        <span>{{ $make }}</span>
                                        <span class="badge bg-primary">{{ $count }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Alerts Last 7 Days Chart --}}
        <div class="card mb-4">
            <div class="card-header">Alerts in Last 7 Days</div>
            <div class="card-body">
                <canvas id="alertsChart"></canvas>
            </div>
        </div>

        {{-- Vehicles by Make --}}


    </div>

    <!--end row-->
@endsection


@push('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    {{-- Your existing Chart.js Alerts Chart --}}
    <script>
        const ctx = document.getElementById('alertsChart').getContext('2d');
        const alertsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($data['alerts_last_7_days']->toArray())) !!},
                datasets: [{
                    label: 'Alerts',
                    data: {!! json_encode(array_values($data['alerts_last_7_days']->toArray())) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            }
        });
    </script>

    {{-- ApexCharts Scripts with Dummy Data --}}
    <script>
        // 1. Monthly Users Line Chart
        new ApexCharts(document.querySelector("#monthlyUsersChart"), {
            chart: {
                type: 'line',
                height: 300
            },
            series: [{
                name: 'Users',
                data: @json($userCounts) // Dummy data
            }],
            xaxis: {
                categories: @json($months)
            }
        }).render();

        // 2. Verified vs Non-Verified Pie Chart
        new ApexCharts(document.querySelector("#verifiedUsersChart"), {
            chart: {
                type: 'pie',
                height: 300
            },
            series: [{{ $data['total_alerts'] }}, {{ $data['verified_alerts'] }}], // Dummy data
            labels: ['Verified', 'Non-Verified'],
            colors: ['#28a745', '#dc3545']
        }).render();

        // 3. Wallet Balance Growth Area Chart
        new ApexCharts(document.querySelector("#walletGrowthChart"), {
            chart: {
                type: 'area',
                height: 300
            },
            series: [{
                name: 'Total Balance',
                data: @json($walletSum) // Dummy data
            }],
            xaxis: {
                categories: @json($allmonths)
            },
            colors: ['#007bff']
        }).render();
    </script>
@endpush
