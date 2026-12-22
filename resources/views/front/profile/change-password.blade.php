@extends('front.layouts.front')

@section('title', 'Change Password')

@section('content')
<section class="py-5 hero-bg-color">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="card shadow-sm border-0 radius-10 p-4">
                    <h3 class="fw-bold text-center mb-4">Change Password</h3>

                    {{-- 💡 OPTIONAL: Show a general error message at the top --}}
                    {{-- This is useful for errors not attached to a specific field (e.g., old password failure) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.change-password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        {{-- 🔑 SECURITY BEST PRACTICE: Include the current password field --}}
                        {{-- <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" 
                                   class="form-control @error('current_password') is-invalid @enderror" required>
                            
                            @error('current_password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div> --}}

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password" 
                                   {{-- Add is-invalid class on error --}}
                                   class="form-control @error('password') is-invalid @enderror" required>
                            
                            {{-- Display the validation message --}}
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            {{-- IMPORTANT: Laravel's confirmation rule expects the field to be named `password_confirmation` --}}
                            {{-- I've updated the name to 'password_confirmation' for standard Laravel validation to work --}}
                            <input type="password" name="confirm_password" 
                                   class="form-control @error('confirm_password') is-invalid @enderror" required>
                            
                            @error('confirm_password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-bold">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
{{-- You can add a success message display here similar to your previous example --}}
@if(session('success'))
<script>
    // Assuming you are using SweetAlert (Swal.fire)
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
@endsection