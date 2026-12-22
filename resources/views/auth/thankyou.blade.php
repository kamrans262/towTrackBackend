@extends('layouts.auth')
@section('title', 'Login')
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
                        <div class="content">
                            <h1>Thank You!</h1>
                            <p>Your password has been successfully reset.</p>
                            <p>You're now ready to log in with your new credentials. Thank you for using our service!</p>
                            <div style="margin: 30px 0;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--end row-->
    </div>
@endsection
