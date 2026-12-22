<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="{{ asset('frontend/images/towtrack-favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title')</title>
    <!-- Bootstrap 5 -->
    <link href="{{ asset('frontend') }}/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome 6 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <link rel="stylesheet" href="{{ asset('frontend') }}/css/custom1.css" />
    @yield('styles')
    <style>
        #map {
            width: 100%;
            height: 250px;
            /* adjust as needed */
            border-radius: 20px;
        }
    </style>
</head>

<body>
    <!-- Navbar (reuse your sticky navbar) -->

    @if (!request()->has('app') || request()->query('app') != 'true')
        @include('front.components.navbar')
    @endif

    <!-- Main Home Content -->
    @yield('content')


    @if (!request()->has('app') || request()->query('app') != 'true')
        @include('front.components.newsletter')
        @include('front.components.footer')
    @endif


    @auth
        @include('front.modals.report-tow-modal')
    @endauth
    @include('front.modals.lookup-modal')



    <!-- jQuery (latest version) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Open on button click
            $(".openReportTow").on("click", function() {
                $("#reportTowModal").modal("show");
            });
        });
    </script>
    <script>
        $('#subscription-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('subscribe.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#subscribe-msg').text(response.message).show();
                    $('#subscription-form')[0].reset();
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Subscription failed!';
                    $('#subscribe-msg').text(msg).addClass('text-danger').show();
                }
            });
        });
    </script>
    <script>
        document.getElementById('community-alerts-link').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    // Redirect with query params
                    window.location.href =
                        `{{ route('alerts.community') }}?latitude=${lat}&longitude=${lng}`;
                }, function(error) {
                    alert('Unable to get your location. Please allow location access.');
                });
            } else {
                alert('Geolocation is not supported by this browser.');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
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

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
            });
        </script>
    @endif

    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: '{{ session('warning') }}',
            });
        </script>
    @endif


    @yield('scripts')
    <script>
        $(document).ready(function() {
            // When modal opens
            $('#reportTowModal').on('shown.bs.modal', function() {
                // Initialize Dropify if not already initialized
                if (!$('#reportUpload').hasClass('dropify-initialized')) {
                    $('#reportUpload').dropify({
                        messages: {
                            'default': ''
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#lookupCity').on('change', function() {
                const selected = $(this).find(':selected');
                const url = selected.data('url');
                const name = selected.data('button-text');
                const tips = selected.data('tips') ;
                console.log(tips);
                if (name) {
                    console.log(name);
                    $('#lookupBtnName').text(name);
                }
                if (url) {
                    $('#lookupInfo').removeClass('d-none');
                    $('#cityName').text(name);
                    $('#lookupGoBtn').attr('href', url);


                    // Populate dynamic tips
                    const tipsList = $('#otherWaysList');
                    tipsList.empty();

                    if (Array.isArray(tips) && tips.length > 0) {
                        $('#otherWaysCard').removeClass('d-none');
                        tips.forEach(tip => {
                            tipsList.append(`<li> ${tip}</li>`);
                        });
                    } else {
                        $('#otherWaysCard').addClass('d-none');
                    }
                } else {
                    $('#lookupInfo').addClass('d-none');
                }
            });

        });

        $('.openLookupModal').click(function() {
            const cityCode = $(this).data('city');
            $('#lookupCity').val(cityCode).trigger('change');
            
            $('#lookupModal').modal('show');
        });
    </script>
    

</body>

</html>
