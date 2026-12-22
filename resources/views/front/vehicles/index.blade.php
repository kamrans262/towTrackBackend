@extends('front.layouts.front')

@section('title', 'My Vehicles')

@section('styles')
<style>
    /* Registered Vehicles Page - Figma Design Match */
    
    /* Page Background */
    .vehicles-page-wrapper {
        background-color: #F5F5F5;
        min-height: 100vh;
        padding-top: 100px;
        padding-bottom: 60px;
    }

    /* Main Container */
    .vehicles-main-container {
        background-color: #E8F8FA;
        border-radius: 30px;
        padding: 60px;
        max-width: 1400px;
        margin: 0 auto;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    /* Empty State Styles */
    .empty-state-content {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 16px;
        font-family: 'Inter', sans-serif;
    }

    .empty-state-subtitle {
        font-size: 1.05rem;
        color: #5A6C7D;
        margin-bottom: 40px;
    }

    .add-vehicle-btn-empty {
        background-color: #2C3E50;
        color: #FFFFFF;
        border: none;
        border-radius: 30px;
        padding: 16px 60px;
        font-size: 1.05rem;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
        display: inline-block;
        text-decoration: none;
    }

    .add-vehicle-btn-empty:hover {
        background-color: #1a252f;
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(44, 62, 80, 0.4);
    }

    /* Vehicles List Header */
    .vehicles-list-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .vehicles-list-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 8px;
    }

    .vehicles-total-count {
        font-size: 1.05rem;
        color: #5A6C7D;
        margin-bottom: 0;
    }

    .add-vehicle-btn-list {
        background-color: #2C3E50;
        color: #FFFFFF;
        border: none;
        border-radius: 30px;
        padding: 14px 40px;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        text-decoration: none;
        display: inline-block;
    }

    .add-vehicle-btn-list:hover {
        background-color: #1a252f;
        color: #FFFFFF;
        transform: translateY(-50%) translateY(-2px);
        box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
    }

    /* Vehicle Table Container */
    .vehicles-table-container {
        background-color: #FFFFFF;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    /* Table Header */
    .vehicles-table-header {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1fr 1.5fr 1fr 1fr;
        gap: 20px;
        padding: 16px 24px;
        background-color: transparent;
        margin-bottom: 20px;
        align-items: center;
    }

    .table-header-cell {
        font-size: 1rem;
        font-weight: 700;
        color: #2C3E50;
        text-align: left;
    }

    /* Vehicle Row */
    .vehicle-row {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1fr 1.5fr 1fr 1fr;
        gap: 20px;
        padding: 20px 24px;
        background-color: #FFFFFF;
        border-radius: 50px;
        margin-bottom: 16px;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .vehicle-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Vehicle Info Column */
    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .vehicle-icon-circle {
        width: 60px;
        height: 60px;
        background-color: #B3E5FC;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .vehicle-icon-circle i {
        font-size: 1.5rem;
        color: #01579B;
    }

    .vehicle-details {
        display: flex;
        flex-direction: column;
    }

    .vehicle-name {
        font-size: 1rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 4px;
    }

    .vehicle-type {
        font-size: 0.875rem;
        color: #78909C;
    }

    /* Table Cell Text */
    .vehicle-cell {
        font-size: 0.95rem;
        color: #5A6C7D;
        text-align: left;
    }

    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-align: center;
        min-width: 100px;
    }

    .status-active {
        background-color: transparent;
        color: #4CAF50;
        border: 2px solid #4CAF50;
    }

    .status-inactive {
        background-color: transparent;
        color: #78909C;
        border: 2px solid #78909C;
    }

    .status-deactive {
        background-color: transparent;
        color: #EF5350;
        border: 2px solid #EF5350;
    }

    /* Action Buttons */
    .vehicle-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: flex-start;
    }

    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: none;
        background-color: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
        padding: 0;
        text-decoration: none;
    }

    .action-btn i {
        font-size: 1.1rem;
    }

    .action-btn-delete {
        color: #2C3E50;
    }

    .action-btn-delete:hover {
        color: #EF5350;
        transform: translateY(-2px);
    }

    .action-btn-edit {
        color: #00BCD4;
    }

    .action-btn-edit:hover {
        color: #0097A7;
        transform: translateY(-2px);
    }

    /* Alert Messages */
    .alert-custom {
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 30px;
        border: none;
    }

    .alert-success-custom {
        background-color: #E8F5E9;
        color: #2E7D32;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .vehicles-table-header,
        .vehicle-row {
            grid-template-columns: 2fr 1.3fr 0.8fr 1.3fr 1fr 1fr;
            gap: 15px;
        }

        .vehicles-main-container {
            padding: 50px 40px;
        }
    }

    @media (max-width: 991px) {
        .vehicles-page-wrapper {
            padding-top: 80px;
        }

        .vehicles-main-container {
            padding: 40px 30px;
            border-radius: 24px;
        }

        .empty-state-title,
        .vehicles-list-title {
            font-size: 1.85rem;
        }

        .add-vehicle-btn-list {
            position: static;
            transform: none;
            margin-top: 20px;
            display: block;
            text-align: center;
        }

        .add-vehicle-btn-list:hover {
            transform: translateY(-2px);
        }

        .vehicles-list-header {
            text-align: center;
        }

        /* Mobile Table Layout */
        .vehicles-table-header {
            display: none;
        }

        .vehicle-row {
            grid-template-columns: 1fr;
            gap: 12px;
            padding: 20px;
        }

        .vehicle-cell {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vehicle-cell::before {
            content: attr(data-label);
            font-weight: 600;
            color: #2C3E50;
            margin-right: 10px;
        }

        .vehicle-actions {
            justify-content: flex-start;
            padding-top: 8px;
            border-top: 1px solid #F0F0F0;
        }
    }

    @media (max-width: 768px) {
        .vehicles-main-container {
            padding: 30px 20px;
            border-radius: 20px;
        }

        .empty-state-title,
        .vehicles-list-title {
            font-size: 1.65rem;
        }

        .empty-state-subtitle,
        .vehicles-total-count {
            font-size: 0.95rem;
        }

        .add-vehicle-btn-empty {
            padding: 14px 50px;
            font-size: 1rem;
        }

        .vehicles-table-container {
            padding: 20px;
        }

        .vehicle-icon-circle {
            width: 50px;
            height: 50px;
        }

        .vehicle-icon-circle i {
            font-size: 1.3rem;
        }

        .vehicle-name {
            font-size: 0.95rem;
        }

        .vehicle-type {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .vehicles-main-container {
            padding: 30px 15px;
        }

        .empty-state-title,
        .vehicles-list-title {
            font-size: 1.5rem;
        }

        .add-vehicle-btn-empty,
        .add-vehicle-btn-list {
            width: 100%;
            padding: 14px 40px;
        }

        .vehicle-row {
            padding: 16px;
        }

        .vehicle-info {
            gap: 12px;
        }

        .status-badge {
            min-width: 90px;
            padding: 6px 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="vehicles-page-wrapper" style="margin-top: 60px">
    <div class="container">
        
        @if (session('success'))
            <div class="alert alert-custom alert-success-custom">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="vehicles-main-container">
            @if ($vehicles->isEmpty())
                <!-- Empty State -->
                <div class="empty-state-content">
                    <h1 class="empty-state-title">No Vehicle Add Yet</h1>
                    <p class="empty-state-subtitle">you haven't added and vehicles yet.</p>
                    <a href="{{ route('vehicles.create') }}" class="add-vehicle-btn-empty">
                        Add Vehicle
                    </a>
                </div>
            @else
                <!-- Vehicles List -->
                <div class="vehicles-list-header">
                    <div>
                        <h1 class="vehicles-list-title">Registered Vehicles</h1>
                        <p class="vehicles-total-count">Total: {{ $vehicles->count() }} Vehicle{{ $vehicles->count() > 1 ? 's' : '' }}</p>
                    </div>
                    <a href="{{ route('vehicles.create') }}" class="add-vehicle-btn-list">
                        Add New Vehicle
                    </a>
                </div>

                <!-- Vehicles Table -->
                <div class="vehicles-table-container">
                    <!-- Table Header -->
                    <div class="vehicles-table-header">
                        <div class="table-header-cell">Vehicle</div>
                        <div class="table-header-cell">License Plate</div>
                        <div class="table-header-cell">Year</div>
                        <div class="table-header-cell">Mileage</div>
                        <div class="table-header-cell">Status</div>
                        <div class="table-header-cell">Action</div>
                    </div>

                    <!-- Vehicle Rows -->
                    @foreach ($vehicles as $vehicle)
                        <div class="vehicle-row">
                            <!-- Vehicle Info -->
                            <div class="vehicle-info">
                                <div class="vehicle-icon-circle">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="vehicle-details">
                                    <span class="vehicle-name">{{ $vehicle->make ?? 'N/A' }} {{ $vehicle->model ?? '' }}</span>
                                    <span class="vehicle-type">Sedan</span>
                                </div>
                            </div>

                            <!-- License Plate -->
                            <div class="vehicle-cell" data-label="License Plate">
                                {{ $vehicle->license_plate ?? 'N/A' }}
                            </div>

                            <!-- Year -->
                            <div class="vehicle-cell" data-label="Year">
                                {{ $vehicle->year ?? '—' }}
                            </div>

                            <!-- Mileage -->
                            <div class="vehicle-cell" data-label="Mileage">
                                {{ $vehicle->mileage ?? '0' }} Mi
                            </div>

                            <!-- Status -->
                            <div class="vehicle-cell" data-label="Status">
                                @php
                                    $statusClass = 'status-inactive';
                                    $statusText = $vehicle->status ?? 'Inactive';
                                    
                                    if (strtolower($statusText) === 'active') {
                                        $statusClass = 'status-active';
                                    } elseif (in_array(strtolower($statusText), ['deactive', 'inactive', 'deleted'])) {
                                        $statusClass = 'status-deactive';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($statusText) }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="vehicle-actions">
                                <button type="button" 
                                        class="action-btn action-btn-delete delete-btn" 
                                        data-vehicle-id="{{ $vehicle->id }}"
                                        title="Delete Vehicle">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="{{ route('vehicles.edit', $vehicle->id) }}" 
                                   class="action-btn action-btn-edit" 
                                   title="Edit Vehicle">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form id="delete-form-{{ $vehicle->id }}" 
                                      action="{{ route('vehicles.destroy', $vehicle->id) }}" 
                                      method="POST" 
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete Vehicle Confirmation
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const vehicleId = this.getAttribute('data-vehicle-id');
                const form = document.getElementById('delete-form-' + vehicleId);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This vehicle will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EF5350',
                    cancelButtonColor: '#78909C',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Success message auto-hide
        const successAlert = document.querySelector('.alert-success-custom');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.transition = 'opacity 0.5s ease';
                successAlert.style.opacity = '0';
                setTimeout(() => {
                    successAlert.remove();
                }, 500);
            }, 5000);
        }
    });
</script>
@endsection