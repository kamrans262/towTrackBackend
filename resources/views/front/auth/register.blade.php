@extends('front.layouts.auth')
@section('title', 'Register')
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

        #show_hide_password {
            position: relative;
        }

        #show_hide_password input,
        #show_hide_confirm_password input {
            padding-right: 45px;
        }

        #show_hide_password a,
        #show_hide_confirm_password a {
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

        .divider-text {
            color: #6c757d;
            font-size: 15px;
            margin: 20px 0;
        }

        .btn-google {
            border: 2px solid #dee2e6;
            border-radius: 30px;
            padding: 12px;
            background: white;
            color: #1a3a4a;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-google:hover {
            background-color: #f8f9fa;
            border-color: #2c5f6f;
            color: #1a3a4a;
        }

        .signup-text {
            color: #6c757d;
            font-size: 15px;
            margin-top: 20px;
        }

        .signup-text a {
            color: #2c5f6f;
            font-weight: 500;
            text-decoration: none;
        }

        .signup-text a:hover {
            text-decoration: underline;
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
        <h2 class="fw-bold text-center">Create Account</h2>
        <p class="text-center">Sign up to get started</p>
        
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            
            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <div class="input-with-icon">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>
            </div>
            
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Johnwhiz@gmail.com" value="{{ old('email') }}" required autocomplete="username">
                </div>
            </div>
            
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock input-icon"></i>
                    <div id="show_hide_password">
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password" placeholder="Enter Password">
                        <a href="javascript:;"><i class="fas fa-eye-slash"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock input-icon"></i>
                    <div id="show_hide_confirm_password">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required autocomplete="new-password" placeholder="Confirm Password">
                        <a href="javascript:;"><i class="fas fa-eye-slash"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Register Button -->
            <button type="submit" class="btn btn-custom_lg w-100 text-white mt-2">Sign Up</button>
        </form>
        
        <!-- Or divider -->
        <div class="text-center divider-text">Or</div>
        
        <!-- Google Button -->
        <a href="{{ route('google.login') }}" class="btn-google w-100">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" width="20" class="me-2">
            Sign up with google
        </a>
        
        <!-- Login Link -->
        <p class="text-center signup-text">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        // Password toggle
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

        // Confirm Password toggle
        $("#show_hide_confirm_password a").on('click', function(event) {
            event.preventDefault();
            if ($('#show_hide_confirm_password input').attr("type") == "text") {
                $('#show_hide_confirm_password input').attr('type', 'password');
                $('#show_hide_confirm_password i').removeClass("fa-eye").addClass("fa-eye-slash");
            } else if ($('#show_hide_confirm_password input').attr("type") == "password") {
                $('#show_hide_confirm_password input').attr('type', 'text');
                $('#show_hide_confirm_password i').removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });
    });
</script>
@endsection