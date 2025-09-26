<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - {{ $title ?? '' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('common/logo.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('adminassets/css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="{{ asset('adminassets/css/feathericon.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminassets/plugins/morris/morris.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('adminassets/css/custom.css') }}">

    <!-- jQuery -->
    <script src="{{ asset('adminassets/js/jquery-3.7.1.min.js') }}"></script>

    <!-- Include Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

    <!-- Include Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Datatables CSS -->
    <link rel="stylesheet" href="{{ asset('adminassets/plugins/datatables/datatables.min.css') }}">

    <!-- Datatables JS -->
    <script src="{{ asset('adminassets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('adminassets/plugins/datatables/datatables.min.js') }}"></script>


    {{-- Summer Note --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    {{-- End --}}


    <!-- Include Quill's CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <!-- Include Quill's JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>




</head>

<style>
    /* Add scrollable container for chat list */
    .chat-list-container {
        max-height: 500px;
        overflow-y: auto;
    }
</style>


<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">

            <!-- Logo -->
            <div class="header-left">
                <a href="{{ route('admin.dashboard') }}" class="logo">
                    <img src="{{ asset('common/logo.png') }}" alt="Poplin" width="50" height="50">
                </a>
                <a href="{{ route('admin.dashboard') }}" class="logo logo-small">
                    <img src="{{ asset('common/logo.png') }}" alt="Logo" width="30" height="30">
                </a>
            </div>
            <!-- /Logo -->

            <a href="javascript:void(0);" id="toggle_btn">
                <i class="fe fe-text-align-left"></i>
            </a>

            <!-- Mobile Menu Toggle -->
            <a class="mobile_btn" id="mobile_btn">
                <i class="fa fa-bars"></i>
            </a>
            <!-- /Mobile Menu Toggle -->

            <!-- Header Right Menu -->
            <ul class="nav user-menu">
                <!-- User Menu -->
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                        <span class="user-img"><img class="rounded-circle"
                                src="{{ asset('adminassets/img/profiles/avatar-01.jpg') }}" width="31"
                                alt="Ryan Taylor"></span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="user-header">
                            <div class="avatar avatar-sm">
                                <img src="{{ asset('adminassets/img/profiles/avatar-01.jpg') }}" alt="User Image"
                                    class="avatar-img rounded-circle">
                            </div>
                            <div class="user-text">
                                <h6>My Perfume Concierge</h6>
                                <p class="text-muted mb-0">Admin</p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}">Profile</a>
                        <a class="dropdown-item" href="{{ route('admin.logout') }}">Logout</a>
                    </div>
                </li>
                <!-- /User Menu -->
            </ul>
            <!-- /Header Right Menu -->
        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        @include('admin.layouts.sidebar')
        <!-- /Sidebar -->

        @yield('section')

    </div>
    <!-- /Main Wrapper -->

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('adminassets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Slimscroll JS -->
    <script src="{{ asset('adminassets/plugins/slimscroll/jquery.slimscroll.min.js') }}"></script>




    <script src="{{ asset('adminassets/plugins/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('adminassets/plugins/morris/morris.min.js') }}"></script>
    <script src="{{ asset('adminassets/js/chart.morris.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('adminassets/js/script.js') }}"></script>

</body>

</html>

{{-- This script is working for number input only  --}}
<script>
    $(document).ready(function() {
        $('.numberOnly').on('input', function() {
            // Remove any non-numeric characters from the input value
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>
{{-- End Script  --}}



@include('admin.layouts.errors')
