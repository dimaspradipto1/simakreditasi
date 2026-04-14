<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>SIM AKREDITASI - Dashboard</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logouis.png') }}" rel="icon">
    <link href="{{ asset('assets/img/logouis.png') }}" rel="logo uis">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    {{-- datatables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css">

    {{-- Boxed Layout Custom CSS --}}
    <style>
        body {
            background-color: #f6f9ff;
        }

        /* --- DESKTOP: FULL-WIDTH HORIZONTAL --- */
        @media (min-width: 1200px) {
            #header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: #fff;
                height: 70px !important;
                padding: 0 20px !important;
                display: flex;
                align-items: center;
                z-index: 1001 !important;
                box-shadow: 0px 2px 20px rgba(1, 41, 112, 0.1);
            }

            #header .container {
                display: flex !important;
                justify-content: space-between !important;
            }

            #sidebar {
                position: fixed;
                top: 70px;
                left: 0;
                right: 0;
                width: 100% !important;
                height: 60px !important;
                display: flex !important;
                align-items: center;
                background: #fff !important;
                padding: 0 20px !important;
                margin: 0 !important;
                z-index: 1000 !important;
                border-bottom: 1px solid #f2f4f8;
                box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.05);
            }

            #sidebar .sidebar-nav {
                display: flex !important;
                flex-direction: row !important;
                padding: 0;
                list-style: none;
                gap: 20px;
            }

            .sidebar-nav .nav-content {
                position: absolute;
                top: 100%;
                background: #fff;
                box-shadow: 0px 5px 20px rgba(1, 41, 112, 0.15);
                padding: 12px 0;
                margin: 0;
                border-radius: 8px;
                z-index: 9999;
                min-width: 220px;
                border: 1px solid #ebeef6;
            }

            .sidebar-nav .nav-item {
                width: auto;
                display: flex;
                align-items: center;
            }

            #main {
                margin-left: 0 !important;
                padding-top: 100px !important;
                /* Header(70) + Sidebar(60) + Gap(10) */
            }

            .toggle-sidebar-btn {
                display: none !important;
            }

            /* --- 3rd Level Menu (Horizontal) --- */
            .sidebar-nav .nav-content .dropdown-submenu {
                position: relative;
            }

            .sidebar-nav .nav-content .dropdown-submenu .dropdown-menu {
                position: absolute;
                top: 0;
                left: 100%;
                margin: 0;
                border-radius: 8px;
                box-shadow: 0px 5px 20px rgba(1, 41, 112, 0.15);
                display: none;
                background: #fff;
                border: 1px solid #ebeef6;
                padding: 10px 0;
            }

            .sidebar-nav .nav-content .dropdown-submenu:hover>.dropdown-menu {
                display: block;
                animation: dropdownFadeIn 0.3s ease;
            }
        }

        /* --- MOBILE & TABLET: DEFAULT VERTICAL --- */
        @media (max-width: 1199px) {
            #header {
                padding: 0 15px !important;
                height: 60px !important;
            }

            #main {
                padding-top: 5px !important;
                /* Header(60) + Gap(20) */
                margin-left: 0 !important;
            }

            #sidebar {
                z-index: 9999 !important;
                top: 60px !important;
            }

            .sidebar-nav {
                display: block !important;
            }
        }

        /* Common Styles */
        .sidebar-nav .nav-link {
            padding: 10px 15px !important;
            background: none !important;
            color: #444444;
            font-size: 15px;
            font-weight: 500;
            border-radius: 6px;
            transition: 0.3s;
            display: flex;
            align-items: center;
        }

        .sidebar-nav .nav-link i:first-child {
            font-size: 18px;
            margin-right: 8px;
            color: #555;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active,
        .sidebar-nav .nav-link:not(.collapsed) {
            color: #fff !important;
            background: #198754 !important;
        }

        .sidebar-nav .nav-link:hover i,
        .sidebar-nav .nav-link.active i,
        .sidebar-nav .nav-link:not(.collapsed) i {
            color: #fff !important;
        }

        .sidebar-nav .nav-content a {
            padding: 8px 20px;
            color: #444;
            font-size: 14px;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .sidebar-nav .nav-content a:hover {
            background: #f0f4fb;
            color: #198754;
        }

        .sidebar-nav .nav-content a i {
            margin-right: 8px;
            font-size: 10px;
        }

        .header-nav .nav-profile img {
            max-height: 35px;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 3px solid #198754 !important;
        }

        .border-thin {
            border-bottom: 2px solid #f2f4f8 !important;
        }
    </style>
    </style>
</head>

<body>
    @include('pages.dashboard.header')
    @include('pages.dashboard.sidebar')

    <main id="main" class="main">
        <div class="container">
            @include('sweetalert::alert')
            @yield('content')
        </div>
    </main><!-- End #main -->
    @include('pages.dashboard.footer')



    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!--fontawesome -->
    <script src="https://kit.fontawesome.com/63b8672806.js" crossorigin="anonymous"></script>


    {{-- datatables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- ckeditor --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.16.2/ckeditor.js"></script>

    @stack('scripts')

    <script>
        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
</body>

</html>
