@extends('layouts.admin')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" />
@endpush
@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Lookup </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.lookups.update', $lookup) }}" method="POST">
                @csrf @method('PUT')
                @include('admin.lookups.form') {{-- Keep your existing Create Driver modal here --}}
                <button type="submit" class="btn btn-success mt-3">Update</button>
            </form>
        </div>


    </div>
@endsection

@section('js')
@endsection
