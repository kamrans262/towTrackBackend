@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">User: {{ $user->name }}</h5>
            <a href="{{ route('admin.payouts.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- User Details --}}
                <div class="col-md-12">
                    <h3>User Details</h3>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Total Earned</th>
                            <td>${{ number_format(@$user->rewards->sum('amount') ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Verified Alerts</th>
                            <td>{{ @$user->verifiedAlerts->count() ?? 0 }}</td>
                        </tr>
                    </table>
                </div>
                <hr>
                <div class="col-md-12 table-responsive">
                    <h3>Payouts</h3>
                    <table class="table table-bordered table-striped datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Requested At</th>
                                <th>Payment Method</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $index => $payout)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $payout->user->name ?? '-' }}</td>
                                    <td>${{ number_format($payout->amount, 2) }}</td>
                                    <td>
                                        @if ($payout->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($payout->status == 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @elseif($payout->status == 'denied')
                                            <span class="badge bg-danger">Denied</span>
                                        @endif
                                    </td>
                                    <td>{{ $payout->created_at->format('d M Y') }}</td>
                                    <td>{{ ucfirst($payout->payout_method) }}</td>
                                    <td>
                                        <a href="{{ route('admin.payouts.show', $payout->id) }}"
                                            class="btn btn-sm btn-secondary"><i class="bx bxs-show"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


            </div>

            <hr>


        </div>
    </div>
@endsection
