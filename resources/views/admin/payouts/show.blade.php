@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Payout Request #{{ $payout->id }}</h5>
            <a href="{{ route('admin.payouts.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- User Details --}}
                <div class="col-md-6">
                    <h6>User Details</h6>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $payout->user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $payout->user->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Total Earned</th>
                            <td>${{ number_format(@$payout->user->rewards->sum('amount') ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Verified Alerts</th>
                            <td>{{ @$payout->user->verifiedAlerts->count() ?? 0 }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Payout Details --}}
                <div class="col-md-6">
                    <h6>Payout Details</h6>
                    <table class="table table-sm table-bordered">
                        <tr>
                            <th>Amount</th>
                            <td>${{ number_format($payout->amount, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Requested At</th>
                            <td>{{ $payout->created_at->format('d M Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Payment Method</th>
                            <td>{{ ucfirst($payout->payout_method) }}</td>
                        </tr>

                        {{-- Dynamic fields based on payout method --}}
                        @if ($payout->payout_method === 'paypal')
                            <tr>
                                <th>PayPal Email</th>
                                <td>{{ $payout->paypal_email ?? '-' }}</td>
                            </tr>
                        @elseif($payout->payout_method === 'payoneer')
                            <tr>
                                <th>Payoneer Email</th>
                                <td>{{ $payout->payoneer_email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Customer ID</th>
                                <td>{{ $payout->payoneer_customer_id ?? '-' }}</td>
                            </tr>
                        @elseif($payout->payout_method === 'bank')
                            <tr>
                                <th>Account Holder</th>
                                <td>{{ $payout->account_holder ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Bank Name</th>
                                <td>{{ $payout->bank_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Account Number</th>
                                <td>{{ $payout->account_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Routing Number</th>
                                <td>{{ $payout->routing_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Account Type</th>
                                <td>{{ ucfirst($payout->account_type ?? '-') }}</td>
                            </tr>
                        @elseif(in_array($payout->payout_method, ['zelle', 'cashapp']))
                            <tr>
                                <th>Handle</th>
                                <td>{{ $payout->payout_handle ?? '-' }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>

            <hr>

            @if ($payout->status != 'paid' && $payout->status != 'denied')
                <form action="{{ route('admin.payouts.update', $payout->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="pending" {{ $payout->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="paid" {{ $payout->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="denied" {{ $payout->status == 'denied' ? 'selected' : '' }}>Denied
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Admin Notes</label>
                                <textarea name="admin_notes" class="form-control" rows="3">{{ old('admin_notes', $payout->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update Payout</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
