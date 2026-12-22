@extends('front.layouts.front')

@section('title', 'My Alerts')

@section('styles')
<style>
    /* Page Background & Layout */
    .alerts-page-wrapper {
        background-color: #F5F5F5;
        min-height: 100vh;
        padding-top: 100px;
        padding-bottom: 60px;
    }

    /* Page Header */
    .alerts-page-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .alerts-page-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 12px;
    }

    /* Alerts Container */
    .alerts-container {
        background-color: #FFFFFF;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Table Header Section */
    .alerts-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .alerts-reported-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2C3E50;
        margin: 0;
    }

    /* Table Styling */
    .alerts-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .alerts-table thead th {
        color: #2C3E50;
        font-weight: 700;
        font-size: 1rem;
        padding: 16px 20px;
        text-align: left;
        border-bottom: 2px solid #F0F0F0;
    }

    .alerts-table tbody td {
        padding: 20px;
        color: #5A6C7D;
        font-size: 0.95rem;
        border-bottom: 1px solid #F0F0F0;
        vertical-align: middle;
    }

    .alerts-table tbody tr:hover {
        background-color: #F8F9FA;
    }

    /* Status Badges (Matching Community Style) */
    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .status-under-review { color: #FFA500; }
    .status-verified { color: #4CAF50; }
    .status-rejected { color: #EF5350; }

    /* Action Icons (Circle Style) */
    .action-icons {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .action-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #2C3E50;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
    }

    .action-icon:hover {
        transform: translateY(-2px);
        color: white;
    }

    .action-icon-view { background-color: #2C3E50; }
    .action-icon-edit { background-color: #00BCD4; }
    .action-icon-delete { background-color: #EF5350; }

    /* Pagination (Same as Community) */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #F0F0F0;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .alerts-table thead { display: none; }
        .alerts-table tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid #F0F0F0;
            border-radius: 12px;
            padding: 16px;
        }
        .alerts-table tbody td {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #F0F0F0;
        }
        .alerts-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
        }
    }
</style>
@endsection

@section('content')
<div class="alerts-page-wrapper" style="margin-top: 50px">
    <div class="container">
        <div class="alerts-page-header">
            <h1 class="alerts-page-title">My Alerts</h1>
            <p class="alerts-page-subtitle">Manage and track the status of your reported alerts</p>
        </div>

        <div class="alerts-container">
            <div class="alerts-table-header">
                <h2 class="alerts-reported-title">Alerts Reported</h2>
                <a href="{{ route('alerts.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-1"></i> New Alert
                </a>
            </div>

            @if($alerts->count() > 0)
                <div class="table-responsive">
                    <table class="alerts-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Date-Time</th>
                                <th class="text-center">Votes</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alerts as $alert)
                                <tr>
                                    <td data-label="Type" class="fw-bold text-dark">
                                        {{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}
                                    </td>
                                    <td data-label="Location">
                                        {{ $alert->location ?? 'N/A' }}
                                    </td>
                                    <td data-label="Date-Time">
                                        {{ $alert->date ? \Carbon\Carbon::parse($alert->date)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td data-label="Votes" class="text-center">
                                        <span class="text-success"><i class="fas fa-arrow-up small"></i> {{ $alert->upvotes_count ?? 0 }}</span>
                                        <span class="text-danger ms-2"><i class="fas fa-arrow-down small"></i> {{ $alert->downvotes_count ?? 0 }}</span>
                                    </td>
                                    <td data-label="Status">
                                        @php
                                            $statusClass = 'status-under-review';
                                            $statusText = ucfirst($alert->status ?? 'Pending');
                                            if(strtolower($alert->status) === 'verified') $statusClass = 'status-verified';
                                            if(strtolower($alert->status) === 'rejected') $statusClass = 'status-rejected';
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td data-label="Action">
                                        <div class="action-icons">
                                            <a href="{{ route('alerts.show', $alert->id) }}" class="action-icon action-icon-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('alerts.edit', $alert->id) }}" class="action-icon action-icon-edit" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <button onclick="confirmDelete('{{ route('alerts.destroy', $alert->id) }}')" class="action-icon action-icon-delete" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing {{ $alerts->firstItem() }} to {{ $alerts->lastItem() }} of {{ $alerts->total() }} results
                    </div>
                    <div class="pagination-controls">
                        {{ $alerts->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <h3 class="text-muted">No alerts reported yet.</h3>
                </div>
            @endif
        </div>
    </div>
</div>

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
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#EF5350",
            cancelButtonColor: "#2C3E50",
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
@endsection