@extends('front.layouts.front')

@section('title', 'Home - community Alerts')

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
            /* Hero BG Color */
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
            /* Light yellow/orange */
            color: #ff9900;
            /* Darker orange text */
            padding: 4px 10px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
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

        /* Table Styling for Responsiveness */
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
                /* fixed width for alignment */
                flex-shrink: 0;
            }
        }
    </style>
@endsection

@section('content')
    <section class="community-alert-main py-5 hero-bg-color">
        <div class="container">
            <h1 class="fw-bold text-center mb-1">Community Alert</h1>
            <p class="text-muted text-center mb-5 lead mx-auto">Monitor And Manage Community Safety Alerts In Real-Time</p>

            <div class="row justify-content-center mb-5">
                <div class="col-12 col-lg-8">
                    <div class="input-group">
                        <input type="text" class="form-control alert-search-input" 
                               placeholder="Search Alerts By Locations, Reporter, Or Description....">
                        <button class="btn filter-btn" type="button" id="button-addon2">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    <section class="community-alert-main py-5">
        <div class="container">

            <div class="alerts-table-wrapper bg-white p-4 radius-10 shadow-sm hero-bg-color">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Alerts Reported</h5>
                    <span class="text-muted">250 Total Alerts</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr class="text-muted small fw-bold">
                                <th>Alert Type</th>
                                <th>Location</th>
                                <th>Date-Time</th>
                                <th>Reported By</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr class="alert-table-row">
                                <td data-label="Alert Type:" class="col-responsive">Illegal Towing</td>
                                <td data-label="Location:" class="col-responsive">Abcd</td>
                                <td data-label="Date-Time:" class="col-responsive">Dec 23-2024 12:00pm</td>
                                <td data-label="Reported By:" class="col-responsive">John Smith</td>
                                <td data-label="Status:" class="col-responsive"><span class="status-review">Under Review</span></td>
                                <td data-label="Actions:" class="col-responsive">
                                    <a href="#" class="alert-action-link action-view me-2">View</a>
                                    <a href="#" class="alert-action-link action-edit">Edit</a>
                                </td>
                            </tr>
                            
                            <tr class="alert-table-row">
                                <td data-label="Alert Type:" class="col-responsive">Illegal Towing</td>
                                <td data-label="Location:" class="col-responsive">Abcd</td>
                                <td data-label="Date-Time:" class="col-responsive">Dec 23-2024 12:00pm</td>
                                <td data-label="Reported By:" class="col-responsive">John Smith</td>
                                <td data-label="Status:" class="col-responsive"><span class="status-review">Under Review</span></td>
                                <td data-label="Actions:" class="col-responsive">
                                    <a href="#" class="alert-action-link action-view me-2">View</a>
                                    <a href="#" class="alert-action-link action-edit">Edit</a>
                                </td>
                            </tr>

                            <tr class="alert-table-row">
                                <td data-label="Alert Type:" class="col-responsive">Illegal Towing</td>
                                <td data-label="Location:" class="col-responsive">Abcd</td>
                                <td data-label="Date-Time:" class="col-responsive">Dec 23-2024 12:00pm</td>
                                <td data-label="Reported By:" class="col-responsive">John Smith</td>
                                <td data-label="Status:" class="col-responsive"><span class="status-review">Under Review</span></td>
                                <td data-label="Actions:" class="col-responsive">
                                    <a href="#" class="alert-action-link action-view me-2">View</a>
                                    <a href="#" class="alert-action-link action-edit">Edit</a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                    <p class="text-muted small mb-3 mb-md-0">Showing 1 To 10 Of 250 Results</p>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            
        </div>
    </section>
@endsection

@section('scripts')    

@endsection
