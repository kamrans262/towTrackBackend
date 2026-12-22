@extends('front.layouts.auth')
@section('title', 'Confirm Password')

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

    .info-box {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .info-box p {
        color: #856404;
        font-size: 14px;
        margin: 0;
        line-height: 1.5;
    }

    .info-box i {
        color: #ffc107;
        margin-right: 8px;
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

    #show_hide_password {
        position: relative;
    }

    #show_hide_password input {
        padding-right: 45px;
    }

    #show_hide_password a {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        text-decoration: none;
        z-index: 2;
        background: transparent;
        border: none;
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

    /* Alert Styling */
    .alert {
        border-radius: 12px;
        margin-bottom: 20px;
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
        <h2 class="fw-bold text-center">Confirm Password</h2>
        <p class="text-center">Verify your identity to continue</p>
        
        <!-- Info Message -->
        <div class="info-box">
            <p>
                <i class="fas fa-shield-alt"></i>
                This is a secure area of the application. Please confirm your password before continuing.
            </p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger text-center">
                {{ $errors->first() }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock input-icon"></i>
                    <div id="show_hide_password">
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="Enter Your Password">
                        <a href="javascript:;"><i class="fas fa-eye-slash"></i></a>
                    </div>
                </div>
                @error('password')
                    <small class="text-danger ms-2">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn btn-custom_lg w-100 text-white mt-2">
                Confirm
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $("#show_hide_password a").on('click', function(event) {
            event.preventDefault();
            if ($('#show_hide_password input').attr("type") == "text") {
                $('#show_hide_password input').attr('type', 'password');
                $('#show_hide_password i').removeClass("fa-eye").addClass("fa-eye-slash");
            } else if ($('#show_hide_password input').attr("type") == "password") {
                $('#show_hide_password input').attr('type', 'text');
                $('#show_hide_password i').removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });
    });
</script>
@endsection