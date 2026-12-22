@extends('front.layouts.front')
@section('title', 'My Payouts')

@section('content')
<div class="page-content">
    <section class="community-alert-main py-5 hero-bg-color">
        <div class="container my-5">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">My Payouts</h3>
                <button class="btn text-white bg-info mt-4 px-5 fw-semibold" data-bs-toggle="modal" data-bs-target="#payoutModal">
                    <i class="bi bi-cash-coin"></i> Request Payout
                </button>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Empty State --}}
            @if ($payouts->isEmpty())
                <div class="text-center py-5">
                    <p>No payout requests found.</p>
                    <h5 class="mt-3 text-muted">You haven’t requested any payouts yet.</h5>
                    <button class="btn text-white bg-info mt-4 px-5 fw-semibold" data-bs-toggle="modal" data-bs-target="#payoutModal">
                        Request Payout
                    </button>
                </div>
            @else
                {{-- Table --}}
                <div class="table-responsive shadow-sm rounded bg-white p-3">
                    <table class="table table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Transaction ID</th>
                                <th>Requested At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $index => $payout)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ ucfirst($payout->payout_method ?? '-') }}</td>
                                    <td>${{ number_format($payout->amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $payout->status == 'paid' ? 'success' : ($payout->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($payout->status ?? 'Pending') }}
                                        </span>
                                    </td>
                                    <td>{{ $payout->transaction_id ?? '—' }}</td>
                                    <td>{{ $payout->created_at?->format('M d, Y') ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>

{{-- 💰 Payout Modal --}}
<div class="modal fade" id="payoutModal" tabindex="-1" aria-labelledby="payoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-semibold" id="payoutModalLabel">Request a Payout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" id="payoutForm">
                @csrf
                <div class="modal-body">
                    {{-- Amount --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Amount ($)</label>
                            <input type="number" name="amount" class="form-control" required min="1" step="0.01">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Select Payout Method</label>
                            <select class="form-select" name="method_id" id="payout_method_id" required>
                                <option value="">Choose Method</option>
                                @foreach ($methods as $method)
                                    <option value="{{ $method->id }}" data-code="{{ $method->code }}">
                                        {{ ucfirst($method->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Dynamic Fields Area --}}
                    <div id="dynamicFields"></div>

                    {{-- Notes --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Add any notes for your payout request..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info text-white fw-semibold">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('payout_method_id');
    const dynamicFields = document.getElementById('dynamicFields');

    methodSelect.addEventListener('change', function () {
        const code = this.selectedOptions[0].dataset.code;
        let html = '';

        switch (code) {
            case 'paypal':
                html = `
                    <div class="mb-3">
                        <label class="form-label fw-semibold">PayPal Email</label>
                        <input type="email" name="paypal_email" class="form-control" required>
                    </div>`;
                break;

            case 'payoneer':
                html = `
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Payoneer Email</label>
                            <input type="email" name="payoneer_email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Customer ID (Optional)</label>
                            <input type="text" name="payoneer_customer_id" class="form-control">
                        </div>
                    </div>`;
                break;

            case 'bank':
                html = `
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Account Holder</label>
                            <input type="text" name="account_holder" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Account Number</label>
                            <input type="text" name="account_number" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Routing Number</label>
                            <input type="text" name="routing_number" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Account Type</label>
                        <select name="account_type" class="form-select" required>
                            <option value="">Select</option>
                            <option value="checking">Checking</option>
                            <option value="savings">Savings</option>
                        </select>
                    </div>`;
                break;

            case 'zelle':
            case 'cashapp':
                html = `
                    <div class="mb-3">
                        <label class="form-label fw-semibold">${code.toUpperCase()} Handle</label>
                        <input type="text" name="payout_handle" class="form-control" required>
                    </div>`;
                break;
        }

        dynamicFields.innerHTML = html;
    });
});
</script>
<script>
$(document).ready(function () {

    // Handle form submit
    $('#payoutForm').on('submit', function (e) {
        e.preventDefault(); // Stop default form submit

        // Serialize form data
        const formData = $(this).serialize();

        // Disable button and show loading
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: "{{ route('payouts.store') }}",
            type: "POST",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                // ✅ Close modal and reset form
                $('#payoutModal').modal('hide');
                $('#payoutForm')[0].reset();
                $('#dynamicFields').html('');

                // ✅ Show success alert
                Swal.fire({
                    icon: 'success',
                    title: 'Payout Requested!',
                    text: response.message || 'Your payout request has been submitted successfully.',
                    confirmButtonColor: '#17a2b8'
                }).then(() => {
                    // Optionally reload the payouts table
                    location.reload();
                });
            },
            error: function (xhr) {
                let message = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            },
            complete: function () {
                submitBtn.prop('disabled', false).text('Submit Request');
            }
        });
    });

});
</script>

@endsection
