@extends('front.layouts.front')
@section('title', 'Vehicle Details')

@section('content')
<section class="community-alert-main py-5 hero-bg-color">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    {{-- Vehicle Header --}}
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-3">
                            @if($vehicle->image && file_exists(storage_path('app/public/' . $vehicle->image)))
                                <img src="{{ asset('storage/' . $vehicle->image) }}" 
                                     alt="{{ $vehicle->make ?? 'Vehicle' }}" 
                                     width="100" 
                                     height="100" 
                                     class="rounded-circle border">
                            @else
                                <img src="{{ asset('frontend/images/home/icons/car.svg') }}" 
                                     alt="Default Vehicle" 
                                     width="100" 
                                     height="100" 
                                     class="rounded-circle border">
                            @endif
                        </div>

                        <div>
                            <h3 class="fw-bold mb-1">
                                {{ $vehicle->make ?? 'Unknown Make' }} {{ $vehicle->model ?? '' }}
                            </h3>
                            <span class="text-muted">{{ $vehicle->license_plate ?? 'No Plate' }}</span>
                        </div>
                    </div>

                    <hr>

                    {{-- Vehicle Details --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Make</p>
                            <p class="fw-semibold">{{ $vehicle->make ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Model</p>
                            <p class="fw-semibold">{{ $vehicle->model ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Year</p>
                            <p class="fw-semibold">{{ $vehicle->year ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Color</p>
                            <p class="fw-semibold">{{ $vehicle->color ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Registration State</p>
                            <p class="fw-semibold">{{ $vehicle->registration_state ?? 'N/A' }}</p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1 text-muted">License Plate</p>
                            <p class="fw-semibold">{{ $vehicle->license_plate ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <hr>

                    {{-- Footer Buttons --}}
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                            ← Back to List
                        </a>

                        <div>
                            <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn text-white bg-info me-2">
                                Edit Vehicle
                            </a>
                            <form action="{{ route('vehicles.destroy', $vehicle->id) }}" 
                                  method="POST" 
                                  class="d-inline delete-form"
                                  onsubmit="return confirm('Are you sure you want to delete this vehicle?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
</section>
@endsection
@section('scripts')
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('.delete-form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This vehicle will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0cd2dd',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
