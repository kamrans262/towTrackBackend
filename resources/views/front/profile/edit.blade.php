@extends('front.layouts.front')

@section('title', 'Edit Profile')

@section('styles')
<style>
    /* Edit Profile Page - Figma Design Match */
    
    /* Page Background */
    .edit-profile-page {
        /* background-color: #F5F5F5; */
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 100px 20px 60px;
    }

    /* Modal Container */
    .edit-profile-modal {
        background-color: #E8F8FA;
        border-radius: 30px;
        padding: 50px 60px;
        max-width: 600px;
        width: 100%;
        position: relative;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* Close Button (Top Right Circle) */
    .edit-profile-close-btn {
        position: absolute;
        top: 24px;
        right: 24px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: transparent;
        border: 2px solid #2C3E50;
        color: #2C3E50;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0;
        z-index: 10;
    }

    .edit-profile-close-btn:hover {
        background-color: #2C3E50;
        color: white;
        transform: rotate(90deg);
    }

    /* Title */
    .edit-profile-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: #2C3E50;
        text-align: center;
        margin-bottom: 40px;
        font-family: 'Inter', sans-serif;
    }

    /* Avatar Section */
    .edit-profile-avatar-section {
        text-align: center;
        margin-bottom: 40px;
    }

    .edit-profile-avatar-wrapper {
        display: inline-block;
        position: relative;
    }

    .edit-profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #FFFFFF;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Change Photo Button */
    .change-photo-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: transparent;
        border: 2px solid #2C3E50;
        color: #2C3E50;
        border-radius: 25px;
        padding: 10px 24px;
        font-size: 0.95rem;
        font-weight: 600;
        margin-top: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .change-photo-btn:hover {
        background-color: #2C3E50;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .change-photo-btn i {
        font-size: 1rem;
    }

    /* Form Labels */
    .edit-profile-label {
        font-size: 1rem;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 10px;
        display: block;
    }

    /* Form Inputs */
    .edit-profile-input {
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

    .edit-profile-input:focus {
        border-color: #0CD2DD;
        box-shadow: 0 0 0 3px rgba(12, 210, 221, 0.1);
        outline: none;
        background-color: #FFFFFF;
    }

    .edit-profile-input::placeholder {
        color: #999999;
    }

    /* Form Group Spacing */
    .edit-profile-form-group {
        margin-bottom: 28px;
    }

    /* Update Button */
    .update-profile-btn {
        background-color: #2C3E50;
        color: #FFFFFF;
        border: none;
        border-radius: 30px;
        padding: 16px 40px;
        font-size: 1.05rem;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        margin-top: 12px;
        box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
    }

    .update-profile-btn:hover {
        background-color: #1a252f;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(44, 62, 80, 0.4);
    }

    .update-profile-btn:active {
        transform: translateY(0);
    }

    /* File Input Hidden */
    #profile_image {
        display: none;
    }

    /* Validation Styles */
    .edit-profile-input.is-invalid {
        border-color: #EF5350;
        box-shadow: 0 0 0 3px rgba(239, 83, 80, 0.1);
    }

    .invalid-feedback {
        color: #C62828;
        font-size: 0.875rem;
        margin-top: 6px;
        display: block;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .edit-profile-page {
            padding: 80px 15px 40px;
        }

        .edit-profile-modal {
            padding: 40px 30px;
            border-radius: 24px;
        }

        .edit-profile-title {
            font-size: 1.85rem;
            margin-bottom: 32px;
        }

        .edit-profile-close-btn {
            width: 32px;
            height: 32px;
            top: 20px;
            right: 20px;
            font-size: 16px;
        }

        .edit-profile-avatar {
            width: 100px;
            height: 100px;
        }

        .edit-profile-input {
            padding: 14px 20px;
            height: 50px;
        }

        .update-profile-btn {
            padding: 14px 32px;
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .edit-profile-modal {
            padding: 30px 20px;
            border-radius: 20px;
        }

        .edit-profile-title {
            font-size: 1.65rem;
        }

        .edit-profile-avatar {
            width: 90px;
            height: 90px;
        }

        .change-photo-btn {
            padding: 8px 20px;
            font-size: 0.9rem;
        }

        .edit-profile-label {
            font-size: 0.95rem;
        }

        .edit-profile-input {
            font-size: 0.9rem;
        }
    }

    /* Loading State */
    .update-profile-btn:disabled {
        background-color: #95a5a6;
        cursor: not-allowed;
        transform: none;
    }

    /* Success Animation */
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

    .edit-profile-modal {
        animation: fadeIn 0.4s ease-out;
    }
</style>
@endsection

@section('content')
<div class="edit-profile-page" style="margin-top: 70px">
    <div class="edit-profile-modal">
        <!-- Close Button -->
        <button type="button" class="edit-profile-close-btn" onclick="window.location.href='{{ route('profile.index') }}'">
            <i class="fas fa-times"></i>
        </button>

        <!-- Title -->
        <h1 class="edit-profile-title">Edit Profile</h1>

        <!-- Form -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm">
            @csrf
            @method('PUT')

            <!-- Avatar Section -->
            <div class="edit-profile-avatar-section">
                <div class="edit-profile-avatar-wrapper">
                    <img id="avatar-preview" 
                         src="{{ $user->avatar ?? asset('frontend/images/home/avatar.svg') }}" 
                         class="edit-profile-avatar" 
                         alt="Profile Picture">
                </div>
                <div>
                    <label for="profile_image" class="change-photo-btn">
                        <i class="fas fa-camera"></i>
                        <span>Change photo</span>
                    </label>
                    <input type="file" name="avatar" id="profile_image" accept="image/*">
                </div>
            </div>

            <!-- Full Name Field -->
            <div class="edit-profile-form-group">
                <label for="name" class="edit-profile-label">Full Name</label>
                <input type="text" 
                       name="name" 
                       id="name"
                       class="edit-profile-input @error('name') is-invalid @enderror" 
                       value="{{ old('name', $user->name) }}" 
                       placeholder="NickJohn"
                       required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="edit-profile-form-group">
                <label for="email" class="edit-profile-label">Email</label>
                <input type="email" 
                       name="email" 
                       id="email"
                       class="edit-profile-input @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}" 
                       placeholder="nickjohn12@gmail.com"
                       required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Update Button -->
            <button type="submit" class="update-profile-btn" id="submitBtn">
                Update Profile
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image Preview Functionality
        const fileInput = document.getElementById('profile_image');
        const imgPreview = document.getElementById('avatar-preview');

        fileInput.addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                const file = event.target.files[0];
                
                // Validate file type
                if (!file.type.match('image.*')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File',
                        text: 'Please select an image file.',
                        confirmButtonColor: '#2C3E50'
                    });
                    event.target.value = '';
                    return;
                }

                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Image size should not exceed 5MB.',
                        confirmButtonColor: '#2C3E50'
                    });
                    event.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Form Submission with Loading State
        const form = document.getElementById('editProfileForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        });

        // Input Focus Effects
        const inputs = document.querySelectorAll('.edit-profile-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    });
</script>

{{-- Success Message --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Profile Updated!',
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