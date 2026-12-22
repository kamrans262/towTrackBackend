@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Alerts</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped datatable" id="alertsTable">
                <thead>
                    <tr>
                        <th>Verified</th>
                        <th>Image</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Car</th>
                        <th>Comments</th>
                        <th>Owner</th>
                        <th>Up Vote</th>
                        <th>Down Vote</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@section('js')
    @include('components.googleaddress')
    <script>
        $(function() {
            $('#alertsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.alerts.data') }}',
                columns: [{
                        data: 'verified',
                        name: 'verified',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'image',
                        name: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'type',
                        name: 'alert_type'
                    },
                    {
                        data: 'location',
                        name: 'location'
                    },
                    {
                        data: 'car',
                        name: 'vehicle.make'
                    },
                    {
                        data: 'comments',
                        name: 'comments'
                    },
                    {
                        data: 'owner',
                        name: 'user.name'
                    },
                    {
                        data: 'upvote',
                        name: 'upvote',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'downvote',
                        name: 'downvote',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });

        $(document).on('change', '.toggle-verified', function() {
            let alertId = $(this).data('id');
            let status = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('admin.alerts.toggleVerified') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: alertId,
                    verified: status
                },
                success: function(res) {
                    alert(res.message);
                }
            });
        });
    </script>
@endsection
