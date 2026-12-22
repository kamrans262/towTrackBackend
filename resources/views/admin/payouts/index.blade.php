@extends('layouts.admin')
@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endpush
@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Payout Requests</h5>
        </div>
        {{-- <div class="card-body">
            <form method="GET" class="row mb-3">
                <!-- User Filter -->
                <div class="col-md-3">
                    <select name="user_id" class="form-control">
                        <option value="">All Users</option>
                        @foreach ($users as $id => $name)
                            <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="denied" {{ request('status') == 'denied' ? 'selected' : '' }}>Denied</option>
                    </select>
                </div>

                <!-- Date Range Filter -->
                <div class="col-md-4">
                    <input type="text" name="date_range" id="date_range" value="{{ request('date_range') }}"
                        class="form-control" placeholder="Select Date Range">
                </div>

                <!-- Submit -->
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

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

        </div> --}}


        <div class="card-body">
            <form id="filterForm" class="row mb-3">
                <div class="col-md-3">
                    <select name="user_id" class="form-control">
                        <option value="">All Users</option>
                        @foreach ($users as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="denied">Denied</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="text" name="date_range" id="date_range" class="form-control"
                        placeholder="Select Date Range">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <table id="payoutsTable" class="table table-bordered table-striped">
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
            </table>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(function() {
            $('#date_range').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    format: 'YYYY-MM-DD',
                    cancelLabel: 'Clear'
                }
            });

            $('#date_range').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format(
                    'YYYY-MM-DD'));
            });

            $('#date_range').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        });
    </script>

    <script>
        $(function() {
            let table = $('#payoutsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.payouts.index') }}",
                    data: function(d) {
                        d.user_id = $('[name=user_id]').val();
                        d.status = $('[name=status]').val();
                        d.date_range = $('[name=date_range]').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'user',
                        name: 'user.name'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'requested_at',
                        name: 'created_at'
                    },
                    {
                        data: 'payout_method',
                        name: 'payout_method'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // ✅ Re-draw table on filter submit
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                table.ajax.reload();
            });
        });
    </script>
@endsection
