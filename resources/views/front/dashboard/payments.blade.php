@extends('front.layouts.front')

@section('title', 'My Payments')

@section('content')
<section class="py-5 hero-bg-color">
    <div class="container">
        <h1 class="fw-bold text-center mb-4">My Payment Summary</h1>

        <div class="card p-4 shadow-sm mb-4">
            <h5 class="fw-bold mb-3">Cycle: {{ $cycle }}</h5>
            <p><strong>Total Earnings:</strong> Rs {{ number_format($totalEarning, 2) }}</p>
            <p><strong>Cycle Earnings:</strong> Rs {{ number_format($cycleEarning, 2) }}</p>
            <p><strong>Your Rank:</strong> {{ $rank ? "#{$rank}" : 'Not Ranked Yet' }}</p>
        </div>

        @if($payment)
            <div class="card p-4 shadow-sm">
                <h5 class="fw-bold mb-3">Latest Payment</h5>
                <p><strong>Amount:</strong> Rs {{ number_format($payment->amount, 2) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($payment->status ?? 'pending') }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y, h:i A') }}</p>
            </div>
        @else
            <div class="alert alert-warning text-center mt-4">
                No payments found for the current cycle.
            </div>
        @endif
    </div>
</section>
@endsection
