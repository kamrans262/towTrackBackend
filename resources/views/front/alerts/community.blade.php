@extends('front.layouts.front')

@section('title', 'Community Alerts')

@section('styles')
<style>
    /* Community Alerts Page - Figma Design Match */
    
    /* Page Background */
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
        font-family: 'Inter', sans-serif;
    }

    .alerts-page-subtitle {
        font-size: 1.05rem;
        color: #5A6C7D;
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

    .total-alerts-count {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2C3E50;
    }

    /* Table Styling */
    .alerts-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .alerts-table thead th {
        background-color: transparent;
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

    .alerts-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Alert Type */
    .alert-type-cell {
        font-weight: 600;
        color: #2C3E50;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-align: center;
    }

    .status-under-review {
        background-color: transparent;
        color: #FFA500;
    }

    .status-verified {
        background-color: transparent;
        color: #4CAF50;
    }

    .status-rejected {
        background-color: transparent;
        color: #EF5350;
    }

    /* Action Icons */
    .action-icons {
        display: flex;
        gap: 16px;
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
    }

    .action-icon:hover {
        background-color: #1a252f;
        transform: translateY(-2px);
    }

    .action-icon-edit {
        background-color: #00BCD4;
    }

    .action-icon-edit:hover {
        background-color: #0097A7;
    }

    .action-icon i {
        font-size: 0.9rem;
    }

    /* Pagination Section */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #F0F0F0;
    }

    .pagination-info {
        font-size: 0.95rem;
        color: #5A6C7D;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-btn {
        padding: 8px 16px;
        border: none;
        background-color: transparent;
        color: #5A6C7D;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pagination-btn:hover:not(:disabled) {
        color: #2C3E50;
    }

    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        background-color: transparent;
        color: #5A6C7D;
    }

    .pagination-number.active {
        background-color: #2C3E50;
        color: #FFFFFF;
    }

    .pagination-number:not(.active):hover {
        background-color: #E8F8FA;
        color: #2C3E50;
    }

    /* Empty State */
    .empty-alerts-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-alerts-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 12px;
    }

    .empty-alerts-text {
        font-size: 1rem;
        color: #78909C;
    }

    /* Responsive Design */
    @media (max-width: 991px) {
        .alerts-page-wrapper {
            padding-top: 80px;
        }

        .alerts-container {
            padding: 30px 20px;
        }

        .alerts-page-title {
            font-size: 2rem;
        }

        .alerts-table-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        /* Mobile Table */
        .alerts-table thead {
            display: none;
        }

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
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #F0F0F0;
        }

        .alerts-table tbody td:last-child {
            border-bottom: none;
        }

        .alerts-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #2C3E50;
            margin-right: 10px;
        }

        .pagination-wrapper {
            flex-direction: column;
            gap: 20px;
        }
    }

    @media (max-width: 768px) {
        .alerts-page-title {
            font-size: 1.75rem;
        }

        .alerts-page-subtitle {
            font-size: 0.95rem;
        }

        .alerts-reported-title,
        .total-alerts-count {
            font-size: 1.25rem;
        }

        .action-icons {
            justify-content: flex-start;
            padding-top: 8px;
        }
    }

    @media (max-width: 576px) {
        .alerts-page-title {
            font-size: 1.5rem;
        }

        .pagination-controls {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="alerts-page-wrapper" style="margin-top: 50px">
    <div class="container">
        <!-- Page Header -->
        <div class="alerts-page-header">
            <h1 class="alerts-page-title">Community Alerts</h1>
            <p class="alerts-page-subtitle">Stay informed about verified alerts and reports near you</p>
        </div>

        <!-- Alerts Container -->
        <div class="alerts-container">
            <!-- Table Header -->
            <div class="alerts-table-header">
                <h2 class="alerts-reported-title">Alerts Reported</h2>
                <div class="total-alerts-count">{{ $alerts->total() }} Total Alerts</div>
            </div>

            <!-- Alerts Table -->
            @if($alerts->count() > 0)
                <table class="alerts-table">
                    <thead>
                        <tr>
                            <th>Alert Type</th>
                            <th>Location</th>
                            <th>Date-Time</th>
                            <th>Reported By</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alerts as $alert)
                            <tr>
                                <td data-label="Alert Type" class="alert-type-cell">
                                    {{ ucfirst(str_replace('_', ' ', $alert->alert_type ?? 'Illegal Towing')) }}
                                </td>
                                <td data-label="Location">
                                    {{ $alert->location ?? 'Abcd' }}
                                </td>
                                <td data-label="Date-Time">
                                    @if($alert->date)
                                        {{ \Carbon\Carbon::parse($alert->date)->format('M d-Y') }}<br>
                                        <small style="color: #78909C;">{{ \Carbon\Carbon::parse($alert->date)->format('h:iA') }}</small>
                                    @else
                                        Dec 23-2024<br>
                                        <small style="color: #78909C;">12:00pm</small>
                                    @endif
                                </td>
                                <td data-label="Reported By">
                                    {{ $alert->user->name ?? 'John Smith' }}
                                </td>
                                <td data-label="Status">
                                    @php
                                        $statusClass = 'status-under-review';
                                        $statusText = 'Under Review';
                                        
                                        if(isset($alert->status)) {
                                            if(strtolower($alert->status) === 'verified') {
                                                $statusClass = 'status-verified';
                                                $statusText = 'Verified';
                                            } elseif(strtolower($alert->status) === 'rejected') {
                                                $statusClass = 'status-rejected';
                                                $statusText = 'Rejected';
                                            }
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </td>
                                <td data-label="Action">
                                    <div class="action-icons">
                                        <a href="{{ route('alerts.show', $alert->id) }}" 
                                           class="action-icon" 
                                           title="View Alert">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('alerts.edit', $alert->id) }}" 
                                           class="action-icon action-icon-edit" 
                                           title="Edit Alert">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing {{ $alerts->firstItem() ?? 1 }} To {{ $alerts->lastItem() ?? 10 }} Of {{ $alerts->total() }} Results
                    </div>
                    <div class="pagination-controls">
                        @if ($alerts->onFirstPage())
                            <button class="pagination-btn" disabled>Previous</button>
                        @else
                            <a href="{{ $alerts->previousPageUrl() }}" class="pagination-btn">Previous</a>
                        @endif

                        @foreach ($alerts->getUrlRange(1, min(3, $alerts->lastPage())) as $page => $url)
                            <button class="pagination-number {{ $page == $alerts->currentPage() ? 'active' : '' }}" 
                                    onclick="window.location='{{ $url }}'">
                                {{ $page }}
                            </button>
                        @endforeach

                        @if ($alerts->hasMorePages())
                            <a href="{{ $alerts->nextPageUrl() }}" class="pagination-btn">Next</a>
                        @else
                            <button class="pagination-btn" disabled>Next</button>
                        @endif
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-alerts-state">
                    <h3 class="empty-alerts-title">No Alerts Found</h3>
                    <p class="empty-alerts-text">There are currently no alerts to display.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false,
        position: 'top-end',
        toast: true,
        background: '#E8F8FA',
        color: '#2C3E50'
    });
</script>
@endif
@endsection