@extends('layouts.auth')
@section('title', 'Forgot Password')
@section('content')
    <div class="">
        <div class="row g-0">

            <div
                class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">

                <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
                    <div class="card-body">
                        <a href="/">
                            <img src="{{ asset('') }}assets/images/idea.png" class="img-fluid auth-img-cover-login"
                                width="100%" height="100%" alt="" />
                        </a>
                    </div>
                </div>

            </div>

            <div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
                <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                    <div class="card-body p-sm-5">
                        <div class="">
                            <div class="mb-4">
                                <h5 class="">Forgot Your Password?</h5>
                                <p class="mb-0">Enter your email to receive a reset link</p>
                            </div>

                            <!-- Session Status -->
                            @if (session('status'))
                                <div class="alert alert-success mb-3">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <!-- Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger mb-3">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form class="row g-3" method="POST" action="{{ route('password.email') }}" onsubmit="disableButton(this)">
                                @csrf
                                <div class="col-12">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="example@domain.com" value="{{ old('email') }}" required autofocus>
                                </div>

                                <div class="col-12 d-grid">
                                    <button type="submit" id="submitBtn" class="btn btn-primary">Send Password Reset Link</button>
                                </div>

                                {{-- <div class="col-12 text-center">
                                    <a href="{{ route('login') }}">Back to Login</a>
                                </div> --}}
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--end row-->
    </div>
@endsection
