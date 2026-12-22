@extends('front.layouts.front')

@section('title', 'Community Alerts')

@section('styles')
<style>
    .alert-search-input {
        height: 55px;
        border-radius: 10px 0 0 10px !important;
        border-right: none;
        box-shadow: none !important;
        border: 1px solid #ccc;
    }

    .alert-search-input:focus {
        border-color: #0cd2dd;
        box-shadow: 0 0 0 0.1rem rgba(12, 210, 221, 0.25);
    }

    .filter-btn {
        width: 55px;
        height: 55px;
        border-radius: 0 10px 10px 0 !important;
        background-color: #f1fbfc;
        border: 1px solid #ccc;
        border-left: none;
        color: #0cd2dd;
        transition: all 0.2s;
    }

    .filter-btn:hover {
        background-color: #0cd2dd;
        color: white;
        border-color: #0cd2dd;
    }

    .alert-table-row {
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s;
    }

    .alert-table-row:hover {
        background-color: #f8f8f8;
    }

    .status-review {
        background-color: #ffedcc;
        color: #ff9900;
        padding: 4px 10px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }

    .status-verified {
        background-color: #d6f5d6;
        color: #28a745;
        padding: 4px 10px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .alert-action-link {
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
    }

    .action-view {
        color: #0cd2dd;
    }

    .action-edit {
        color: #766f6f;
    }

    @media (max-width: 992px) {
        .table thead {
            display: none;
        }

        .alert-table-row {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 15px;
        }

        .alert-table-row .col-responsive {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
        }

        .alert-table-row .col-responsive::before {
            content: attr(data-label);
            font-weight: bold;
            color: #555;
            width: 120px;
            flex-shrink: 0;
        }
    }
</style>
@endsection

@section('content')
<section class="community-alert-main py-5 hero-bg-color">
    <div class="container">
        <h1 class="fw-bold text-center mb-1">Community Alerts</h1>
        <p class="text-muted text-center mb-5 lead mx-auto">Monitor and Manage Community Safety Alerts in Real-Time</p>

        <div class="row justify-content-center mb-5">
            <div class="col-12 col-lg-8">
                <div class="input-group">
                    <input type="text" class="form-control alert-search-input"
                           placeholder="Search Alerts By Location or Type..." id="searchInput">
                    <button class="btn filter-btn" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="alerts-table-wrapper bg-white p-4 radius-10 shadow-sm hero-bg-color">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Alerts Reported</h5>
                <a href="{{ route('alerts.create') }}" class="btn btn-sm btn-primary">+ New Alert</a>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless align-middle">
                    <thead>
                        <tr class="text-muted small fw-bold">
                            <th>Alert Type</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alerts as $alert)
                        <tr class="alert-table-row">
                            <td data-label="Alert Type:" class="col-responsive">{{ $alert->alert_type }}</td>
                            <td data-label="Location:" class="col-responsive">{{ $alert->location ?? 'N/A' }}</td>
                            <td data-label="Date:" class="col-responsive">{{ $alert->date ? \Carbon\Carbon::parse($alert->date)->format('M d, Y h:i A') : 'N/A' }}</td>
                            <td data-label="Status:" class="col-responsive">
                                <span class="{{ $alert->status === 'verified' ? 'status-verified' : 'status-review' }}">
                                    {{ ucfirst($alert->status ?? 'Pending') }}
                                </span>
                            </td>
                            <td data-label="Actions:" class="col-responsive">
                                <a href="{{ route('alerts.show', $alert->id) }}" class="alert-action-link action-view me-2">View</a>
                                <a href="{{ route('alerts.edit', $alert->id) }}" class="alert-action-link action-edit me-2">Edit</a>
                                <a href="#" class="alert-action-link text-danger"
                                   onclick="confirmDelete('{{ route('alerts.destroy', $alert->id) }}')">Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No alerts found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $alerts->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</section>

<form id="deleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    function confirmDelete(url) {
        Swal.fire({
            title: "Are you sure?",
            text: "This alert will be permanently deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#0cd2dd",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deleteForm');
                form.action = url;
                form.submit();
            }
        });
    }
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
@endsection
