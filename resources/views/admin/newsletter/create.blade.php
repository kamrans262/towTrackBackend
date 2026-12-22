@extends('layouts.admin')
@push('style')
@endpush
@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Lookup </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.lookups.store') }}" method="POST">
                @csrf
                @include('admin.lookups.form') {{-- Keep your existing Create Driver modal here --}}
                <button type="submit" class="btn btn-success mt-3">Save</button>
            </form>
        </div>
    </div>
@endsection

@section('js')
@endsection
