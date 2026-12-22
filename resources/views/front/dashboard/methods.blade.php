@extends('front.layouts.front')

@section('title', 'Payment Methods')

@section('content')
<section class="py-5 hero-bg-color">
    <div class="container">
        <h1 class="fw-bold text-center mb-4">Available Payment Methods</h1>

        <div class="row justify-content-center">
            @forelse($methods as $method)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 text-center p-4 radius-10">
                        <h5 class="fw-bold mb-2">{{ $method->name }}</h5>
                        <p class="text-muted mb-0">Code: <strong>{{ $method->code }}</strong></p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No payment methods available.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
