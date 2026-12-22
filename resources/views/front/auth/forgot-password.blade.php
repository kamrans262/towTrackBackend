@extends('front.layouts.auth')
@section('title', 'Forgot Password')

@section('styles')
<style>
    body {
        height: 100vh;
        margin: 0;
        background-color: #ffffff;
    }

    .login-section_lg {
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 30px;
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 32px;
        color: #333;
        text-decoration: none;
    }

    .login-box_lg {
        width: 100%;
        max-width: 480px;
        background: #e6fbfc;
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .login-box_lg h2 {
        color: #1a3a4a;
        font-size: 32px;
        margin-bottom: 8px;
    }

    .login-box_lg > p {
        color: #6c757d;
        font-size: 16px;
        margin-bottom: 30px;
    }

    .form-label {
        color: #1a3a4a;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 15px;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 18px;
        z-index: 2;
    }

    .input-with-icon .form-control {
        padding-left: 45px;
    }

    .form-control {
        border-radius: 30px;
        border: 1px solid #dee2e6;
        padding: 12px 15px;
        font-size: 15px;
        height: auto;
        background-color: #ffffff;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #2c5f6f;
        background-color: #ffffff;
    }

    .btn-custom_lg {
        background-color: #2c5f6f;
        border: none;
        border-radius: 30px;
        padding: 14px;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-custom_lg:hover {
        background-color: #234b58;
    }

    .back-link {
        color: #2c5f6f;
        font-size: 15px;
        text-decoration: none;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    /* Alert Styling */
    .alert {
        border-radius: 12px;
        margin-bottom: 20px;
    }

    /* Icon in alert */
    .alert i {
        margin-right: 8px;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .login-box_lg {
            padding: 40px 25px;
        }

        .close-btn {
            top: 15px;
            right: 15px;
            width: 35px;
            height: 35px;
        }
    }
</style>
@endsection

@section('content')
<div class="login-section_lg">
    <!-- Close Button -->
    <a href="{{ url('/') }}" class="close-btn">×</a>
    
    <div class="login-box_lg">
        <h2 class="fw-bold text-center">Forgot Password?</h2>
        <p class="text-center">No worries, we'll send you reset instructions</p>
        
        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle"></i>{{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle"></i>{{ $errors->first() }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="example@domain.com" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn btn-custom_lg w-100 text-white mt-2">
                Send Reset Link
            </button>
        </form>
        
        <!-- Back to Login -->
        <p class="text-center mt-4 mb-0">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fas fa-arrow-left me-1"></i>Back to Login
            </a>
        </p>
    </div>
</div>
@endsection