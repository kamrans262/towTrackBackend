<!doctype html>
<html lang="en" class="semi-dark">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('fav.png') }}" type="image/png" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--plugins-->

    <!-- Bootstrap CSS -->
    <link href="{{ asset('') }}assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('') }}assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('') }}assets/css/app.css" rel="stylesheet">
    <link href="{{ asset('') }}assets/css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <!-- Theme Style CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('') }}assets/css/adminstyle.css" />
    <link rel="stylesheet" href="{{ asset('') }}assets/css/custom.css" />
    <title>Tow Track Whiz - Admin Dashboard</title>

    <style>
        .text-white h3,
        .text-white h6 {
            color: white;
        }

        #loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            /* Dark transparent background */
            z-index: 999999;
            display: none;
            /* Hidden by default */
            align-items: center;
            justify-content: center;
        }

        .loader-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            /* Slightly transparent background */
            padding: 20px;
            border-radius: 10px;
        }

        .dataTables_length label {
            display: flex;
        }

        .dataTables_length label select {
            width: 72px;
        }

        .dataTables_filter label {
            justify-content: end;
            display: flex;
        }

        .dataTables_filter label input {
            width: 200px;
        }

        .dt-row {
            margin-top: 20px;
        }

        .dropbtn {
            background: transparent;
            border: none;
        }

        @media (max-width: 700px) {
            .dataTables_filter label input {
                width: 100%;
                margin-top: 10px;
            }
        }

        @media (max-width: 567px) {
            .fc-header-toolbar {
                display: flex;
                flex-direction: column;
                align-items: center;
                /* center align */
                gap: 10px;
                /* thoda space between chunks */
            }

            .fc-header-toolbar .fc-toolbar-chunk {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    @stack('style')
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        @include('admin.components.sidebar')
        <!--end sidebar wrapper -->
        <!--start header -->

        @include('admin.components.header')
        <!--end header -->
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                @yield('content')
            </div>
        </div>
        <!--end page wrapper -->

        @include('components.loader')
    </div>
    <!--end wrapper-->

    <!-- Bootstrap JS -->
    <script src="{{ asset('') }}assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="{{ asset('') }}assets/js/jquery.min.js"></script>
    <script src="{{ asset('') }}assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="{{ asset('') }}assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="{{ asset('') }}assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="{{ asset('') }}assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="{{ asset('') }}assets/plugins/chartjs/js/chart.js"></script>
    <script src="{{ asset('') }}assets/plugins/sparkline-charts/jquery.sparkline.min.js"></script>
    <!--notification js -->
    <!--app JS-->
    <script src="{{ asset('') }}assets/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // $(document).ready(function() {
        //     $('.datatable').DataTable({
        //         responsive: true,
        //         pageLength: 10,
        //         language: {
        //             lengthMenu: "_MENU_", // sirf dropdown dikhayega, text hide ho jayega
        //             search: "_INPUT_", // sirf search box dikhayega, label hide ho jayega
        //             searchPlaceholder: "Search..."
        //         }
        //     });
        // });
    </script>

    <script>
        @if (Session::has('success'))
            swal.fire('', "{{ Session::get('success') }}", 'success');
        @endif
        @if (Session::has('error'))
            swal.fire('', "{{ Session::get('error') }}", 'error');
        @endif
        @if (isset($errors) && count($errors) > 0)
            swal.fire('', "{{ $errors->first() }}", 'error');
        @endif



        function deleteEntry(el, url) {
            let ro = $(el).closest('.trr'); // ✅ Now 'el' is button that was clicked

            Swal.fire({
                title: 'Are you sure?',
                text: "This facility will be deleted permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function() {
                            ro.remove();
                            toastr.success('Facility deleted successfully.');
                            window.location.reload();
                        },
                        error: function(xhr) {
                            toastr.error('Delete failed: ' + (xhr.responseJSON.message ||
                                'Something went wrong'));
                        }
                    });
                }
            });
        }
    </script>


    @yield('js')
    @stack('script')
</body>

</html>
