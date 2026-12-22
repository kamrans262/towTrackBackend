@extends('front.layouts.front')

@section('title', 'Edit Vehicle')

@section('styles')
<style>
    /* Edit Vehicle Page - Figma Design Match */
    
    /* Page Background */
    .edit-vehicle-page-wrapper {
        background-color: #F5F5F5;
        min-height: 100vh;
        padding-top: 100px;
        padding-bottom: 60px;
    }

    /* Main Container */
    .edit-vehicle-container {
        background-color: #E8F8FA;
        border-radius: 30px;
        padding: 60px;
        max-width: 1100px;
        margin: 0 auto;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    /* Page Title */
    .edit-vehicle-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: #2C3E50;
        text-align: center;
        margin-bottom: 12px;
        font-family: 'Inter', sans-serif;
    }

    /* Subtitle */
    .edit-vehicle-subtitle {
        font-size: 1.05rem;
        color: #5A6C7D;
        text-align: center;
        margin-bottom: 50px;
    }

    /* Form Layout */
    .vehicle-form {
        max-width: 900px;
        margin: 0 auto;
    }

    /* Form Group */
    .form-group-vehicle {
        margin-bottom: 28px;
    }

    /* Form Label */
    .form-label-vehicle {
        font-size: 1rem;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 10px;
        display: block;
    }

    .form-label-vehicle .required-star {
        color: #EF5350;
        margin-left: 4px;
    }

    /* Form Input */
    .form-input-vehicle {
        background-color: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 30px;
        padding: 16px 24px;
        font-size: 0.95rem;
        color: #2C3E50;
        width: 100%;
        transition: all 0.3s ease;
        height: 56px;
    }

    .form-input-vehicle:focus {
        border-color: #0CD2DD;
        box-shadow: 0 0 0 3px rgba(12, 210, 221, 0.1);
        outline: none;
        background-color: #FFFFFF;
    }

    .form-input-vehicle::placeholder {
        color: #999999;
    }

    /* Validation States */
    .form-input-vehicle.is-invalid {
        border-color: #EF5350;
        box-shadow: 0 0 0 3px rgba(239, 83, 80, 0.1);
    }

    .form-input-vehicle.is-invalid:focus {
        border-color: #EF5350;
        box-shadow: 0 0 0 3px rgba(239, 83, 80, 0.15);
    }

    .invalid-feedback {
        color: #C62828;
        font-size: 0.875rem;
        margin-top: 6px;
        display: block;
    }

    /* Action Buttons */
    .vehicle-action-buttons {
        display: flex;
        gap: 16px;
        margin-top: 20px;
    }

    .submit-vehicle-btn {
        background-color: #2C3E50;
        color: #FFFFFF;
        border: none;
        border-radius: 30px;
        padding: 16px 60px;
        font-size: 1.05rem;
        font-weight: 600;
        transition: all 0.3s ease;
        flex: 1;
        box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
    }

    .submit-vehicle-btn:hover {
        background-color: #1a252f;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(44, 62, 80, 0.4);
    }

    .cancel-vehicle-btn {
        background-color: transparent;
        color: #78909C;
        border: 2px solid #78909C;
        border-radius: 30px;
        padding: 16px 60px;
        font-size: 1.05rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .cancel-vehicle-btn:hover {
        background-color: #78909C;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    /* Two Column Layout */
    .form-row-vehicle {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    /* Responsive Design */
    @media (max-width: 991px) {
        .edit-vehicle-page-wrapper {
            padding-top: 80px;
        }

        .edit-vehicle-container {
            padding: 50px 40px;
            border-radius: 24px;
        }

        .edit-vehicle-title {
            font-size: 1.85rem;
        }

        .edit-vehicle-subtitle {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 768px) {
        .edit-vehicle-container {
            padding: 40px 30px;
            border-radius: 20px;
        }

        .edit-vehicle-title {
            font-size: 1.65rem;
        }

        .edit-vehicle-subtitle {
            font-size: 0.9rem;
            margin-bottom: 40px;
        }

        .form-row-vehicle {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-input-vehicle {
            padding: 14px 20px;
            height: 50px;
        }

        .vehicle-action-buttons {
            flex-direction: column;
        }

        .submit-vehicle-btn,
        .cancel-vehicle-btn {
            width: 100%;
            padding: 14px 40px;
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .edit-vehicle-container {
            padding: 30px 20px;
        }

        .edit-vehicle-title {
            font-size: 1.5rem;
        }

        .form-label-vehicle {
            font-size: 0.95rem;
        }

        .form-input-vehicle {
            font-size: 0.9rem;
        }
    }

    /* Loading Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .edit-vehicle-container {
        animation: fadeIn 0.4s ease-out;
    }
</style>
@endsection

@section('content')
<div class="edit-vehicle-page-wrapper" style="margin-top: 50px">
    <div class="container">
        <div class="edit-vehicle-container">
            <!-- Page Header -->
            <h1 class="edit-vehicle-title">Edit Vehicle</h1>
            <p class="edit-vehicle-subtitle">Update your vehicle details below.</p>

            <!-- Vehicle Form -->
            <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" class="vehicle-form" id="vehicleForm">
                @csrf
                @method('PUT')

                <!-- Row 1: License Plate & Make -->
                <div class="form-row-vehicle">
                    <div class="form-group-vehicle">
                        <label for="license_plate" class="form-label-vehicle">
                            License Plate<span class="required-star">*</span>
                        </label>
                        <input type="text" 
                               name="license_plate" 
                               id="license_plate"
                               class="form-input-vehicle @error('license_plate') is-invalid @enderror" 
                               placeholder="e.g. ABC-2345"
                               value="{{ old('license_plate', $vehicle->license_plate) }}" 
                               required>
                        @error('license_plate')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-vehicle">
                        <label for="make" class="form-label-vehicle">Make</label>
                        <input type="text" 
                               name="make" 
                               id="make"
                               class="form-input-vehicle @error('make') is-invalid @enderror" 
                               placeholder="e.g.Honda"
                               value="{{ old('make', $vehicle->make) }}">
                        @error('make')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Model & Year -->
                <div class="form-row-vehicle">
                    <div class="form-group-vehicle">
                        <label for="model" class="form-label-vehicle">Model</label>
                        <input type="text" 
                               name="model" 
                               id="model"
                               class="form-input-vehicle @error('model') is-invalid @enderror" 
                               placeholder="e.g. Civic"
                               value="{{ old('model', $vehicle->model) }}">
                        @error('model')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-vehicle">
                        <label for="year" class="form-label-vehicle">Year</label>
                        <input type="number" 
                               name="year" 
                               id="year"
                               class="form-input-vehicle @error('year') is-invalid @enderror" 
                               placeholder="e.g. 2020"
                               min="1900" 
                               max="{{ date('Y') }}"
                               value="{{ old('year', $vehicle->year) }}">
                        @error('year')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Row 3: Color & Registration State -->
                <div class="form-row-vehicle">
                    <div class="form-group-vehicle">
                        <label for="color" class="form-label-vehicle">Color</label>
                        <input type="text" 
                               name="color" 
                               id="color"
                               class="form-input-vehicle @error('color') is-invalid @enderror" 
                               placeholder="e.g. Red"
                               value="{{ old('color', $vehicle->color) }}">
                        @error('color')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group-vehicle">
                        <label for="registration_state" class="form-label-vehicle">Registration State</label>
                        <input type="text" 
                               name="registration_state" 
                               id="registration_state"
                               class="form-input-vehicle @error('registration_state') is-invalid @enderror" 
                               placeholder="e.g. California"
                               value="{{ old('registration_state', $vehicle->registration_state) }}">
                        @error('registration_state')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="vehicle-action-buttons">
                    <button type="submit" class="submit-vehicle-btn" id="submitBtn">
                        Update Vehicle
                    </button>
                    <a href="{{ route('vehicles.index') }}" class="cancel-vehicle-btn">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form Submission Loading State
        const form = document.getElementById('vehicleForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        });

        // Input Focus Effects
        const inputs = document.querySelectorAll('.form-input-vehicle');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Clear validation on input
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                    const feedback = this.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.style.display = 'none';
                    }
                }
            });
        });
    });
</script>

{{-- Success Message --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Vehicle Updated!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false,
        position: 'top-end',
        toast: true,
        background: '#E8F8FA',
        color: '#2C3E50'
    });
</script>
@endif

{{-- Error Messages --}}
@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: '@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach',
        confirmButtonColor: '#2C3E50'
    });
</script>
@endif
@endsection