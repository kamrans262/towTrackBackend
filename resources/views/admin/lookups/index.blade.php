@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Lookups</h3>
            <a href="{{ route('admin.lookups.create') }}" class="btn btn-primary">Add New</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>City Name</th>
                        <th>City Code</th>
                        <th>Lookup URL</th>
                        <th>Button Text</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lookups_all as $lookup)
                        <tr>
                            <td>{{ $lookup->id }}</td>
                            <td>{{ $lookup->city_name }}</td>
                            <td>{{ $lookup->city_code }}</td>
                            <td><a href="{{ $lookup->lookup_url }}" target="_blank">{{ $lookup->lookup_url }}</a></td>
                            <td>{{ $lookup->button_text }}</td>

                            <td>
                                <a href="{{ route('admin.lookups.edit', $lookup) }}" class="btn btn-sm btn-primary"><i
                                        class="bx bxs-edit"></i></a>
                                <button onclick="deleteEntry(this, '{{ route('admin.lookups.destroy', $lookup) }}')"
                                    class="btn btn-sm btn-danger"><i class="bx bxs-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('js')
@endsection
