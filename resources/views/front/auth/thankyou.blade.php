@extends('front.layouts.auth')
@section('title', 'Password Reset Successful')

@section('styles')
<style>
    body {
        height: 100vh;
        margin: 0;
    }

    .thankyou-section_lg {
        background-color: #eaf7fa;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        padding: 30px;
    }

    .thankyou-box_lg {
        width: 100%;
        max-width: 400px;
        background: #fff;
        border-radius: 15px;
        padding: 40px 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .thankyou-box_lg h2 {
        font-weight: 700;
        color: #0dcaf0;
        margin-bottom: 15px;
    }

    .thankyou-box_lg p {
        color: #6c757d;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .btn-custom_lg {
        background-color: #0dcaf0;
        border: none;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-custom_lg:hover {
        background-color: #0bb8dd;
    }

    .map-section_lg img {
        width: 100%;
        height: 100vh;
        object-fit: cover;
    }

    @media (max-width: 991px) {
        .thankyou-section_lg {
            height: auto;
            padding: 40px 20px;
            flex-direction: column;
        }

        .map-section_lg {
            display: none;
        }

        body {
            background-color: #eaf7fa;
        }
    }

    @media (max-width: 576px) {
        .map-section_lg img {
            height: 250px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">

        <!-- Left Thank You Section -->
        <div class="col-12 col-md-8 d-flex justify-content-center align-items-center thankyou-section_lg">
            <div class="thankyou-box_lg">
                <h2>Password Reset Successful 🎉</h2>
                <p>Your password has been successfully reset.</p>
                <p>You can now log in using your new credentials.</p>

                <a href="{{ route('login') }}" class="btn btn-custom_lg w-100 mt-4">Go to Login</a>
            </div>
        </div>

        <!-- Right Map Section -->
        <div class="col-12 col-md-4 map-section_lg">
            <img src="{{ asset('frontend/images/login_reg_side.jpeg') }}" alt="Map Image">
        </div>

    </div>
</div>
@endsection
