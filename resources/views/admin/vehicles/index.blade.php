@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Vehicles</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped" id="vehiclesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Plate Number</th>
                        <th>Model</th>
                        <th>Make</th>
                        <th>Color</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Registration State</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@section('js')
    @include('components.googleaddress')
    <script>
        $(function() {
            $('#vehiclesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.vehicles.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'license_plate',
                        name: 'license_plate'
                    },
                    {
                        data: 'model',
                        name: 'model'
                    },
                    {
                        data: 'make',
                        name: 'make'
                    },
                    {
                        data: 'color',
                        name: 'color',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'assigned_to',
                        name: 'user.name'
                    },
                    {
                        data: 'registration_state',
                        name: 'registration_state'
                    },
                ]
            });
        });
    </script>
@endsection
