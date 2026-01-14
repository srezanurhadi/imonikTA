<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('/img/icon.png') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/css/alert.css') }}" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/modal.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha384-k6RqeWeci5ZR/Lv4MR0sA0FfDOMKJZ59ZQ8K8hQyH3U8IIKcM96lYDQ2Bf5OUbi" crossorigin="anonymous">
    @yield('style')
    <style>
        @font-face {
            font-family: rali;
            src: url('{{ asset('/rali.ttf') }}');
        }

        body {
            font-family: 'Lato', sans-serif;
            margin: 0;
            overflow-x: hidden;
            background-color: #F0F1F1;
        }

        .page-wrapper {
            display: flex;
            width: 100%;
            flex-direction: column;
            min-height: 100vh;
        }

        .sidebar {
            width: 200px;
            transition: width 0.3s, margin-left 0.3s;
            position: fixed;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .body-wrapper {
            flex: 1;
            margin-left: 200px;
            width: calc(100% - 200px);
            transition: margin-left 0.3s, width 0.3s;
        }

        .body-wrapper.sidebar-collapsed {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            padding: 0;
            text-align: left;
        }

        .left-section {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .app-header .navbar {
            padding: 10px 0;
        }

        .app-header {
            transition: margin-left 0.3s, width 0.3s;
            width: calc(100% - 250px);
            position: fixed;
            top: 0;
            right: 0;
            z-index: 1001;
            background-color: #F0F1F1;
            height: 70px;
        }

        .app-header.sidebar-collapsed {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        .content-container {
            padding-top: 30px;
            transition: padding-top 0.3s;
            margin-top: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .profile {
            margin-left: auto;
            display: flex;
            align-items: center;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .profile-name {
            font-weight: bold;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            max-width: 100%;
            /* ini tadi tak ubah */
        }

        .navbar-collapse {
            justify-content: end;
        }

        .navbar .container-fluid {
            padding-left: 0;
            padding-right: 20px;
        }

        .footer {
            padding: 10px 0;
            font-size: 14px;
            text-align: center;
            margin-top: auto;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            overflow: hidden;
        }

        .modal.show {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .modal-dialog {
            margin: 0 auto;
            max-width: 800px;
            width: 95%;
            position: relative;
            pointer-events: auto;
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            max-height: 90vh;
            background-color: #fff;
            border-radius: 0.3rem;
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.5);
        }

        .modal-body {
            position: relative;
            flex: 1 1 auto;
            padding: 1rem;
            overflow-y: auto;
        }

        .modal-backdrop {
            z-index: 1040;
        }

        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden;
            padding-right: 0 !important;
            /* Prevent layout shift */
        }

        @media (max-width: 768px) {
            .modal-dialog {
                width: 90%;
                margin: 10px auto;
            }

            .modal-content {
                max-height: 80vh;
            }
        }


        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                z-index: 1001;
                top: auto;
            }

            .app-header {
                width: 100% !important;
                margin-left: 0 !important;
                position: sticky;
                top: auto;
                z-index: 900;
                background-color: #F0F1F1;
                transition: top 0.3s ease-in-out;
                margin-bottom: 0px;
            }

            .body-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
                margin-top: 0px;
            }

            .content-container {
                position: relative;
                margin-top: 0;
                width: 100%;
            }

            .page-wrapper {
                display: flex;
                flex-direction: column;
                padding-top: 0;
                /* Remove default padding */
            }

            .sidebar.collapsed {
                width: 100%;
                height: auto;
            }

            .navbar {
                padding: 5px 10px;
            }

            .profile {
                flex-direction: row;
                justify-content: flex-end;
                align-items: center;
            }

            .profile img {
                margin-right: 10px;
            }

            .profile .nav-item.dropdown {
                margin-left: 0;
            }

            .profile .nav-link {
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .profile .nav-link i {
                font-size: 16px;
                margin-left: 5px;
            }

            .page-title {
                font-size: 20px;
            }

            .container-fluid {
                padding: 10px;
            }

            .page-wrapper {
                display: flex;
                flex-direction: column;
            }

            .sidebar.collapsed {
                width: 100%;
                height: auto;
            }

            .sidebar.collapsed+.body-wrapper .app-header {
                top: auto;
            }
        }

        /* Additional responsive improvements */
        @media (max-width: 480px) {
            .profile-name {
                display: none;
            }

            content-container {
                align-content: center;
                width: auto;
            }

            .navbar .container-fluid {
                padding-left: 5px;
                padding-right: 5px;
            }

            .footer {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        @include('partials.sidebar')
        <div class="body-wrapper" id="content-area">
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="container-fluid">
                        <div class="left-section" style="flex-grow: 1; display: flex; align-items: center;">
                            <h1 class="page-title" id="pageTitle"></h1>
                        </div>
                        <div class="profile d-flex align-items-center">
                            <img src="{{ asset('/assets/images/user 1.png') }}" alt="Profile Picture"
                                class="rounded-circle">
                            <span class="profile-name">{{ Auth::user()->username }}</span>
                            <div class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-chevron-down ms-2"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="/logout" class="btn btn-outline-success mx-3 mt-2 d-block">Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>

            <div class="content-container">
                <div class="container-fluid">
                    <center>
                        <div id="toast">
                            <div class="checkicon"><i class="fas fa-check-square"></i></div>
                            <span id="text"></span>
                        </div>
                    </center>

                    @yield('content')

                    <!-- Footer -->
                    <footer class="footer">
                        <span>Developed by OmahIoT</span>
                    </footer>
                </div>
            </div>
        </div>
    </div>

    {{-- start modal --}}
    <div id="simpleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h2 id="modalHeader">Chart Modal</h2>
                    <small id="modalDesc">Desc</small>
                </div>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div id="chart_container"></div>
            </div>
        </div>
    </div>
    {{-- end modal --}}

    <!-- Include necessary scripts -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.4/raphael-min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/justgage/1.2.9/justgage.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ asset('/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('/assets/js/app.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('/assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('/assets/js/d3-v3.min.js') }}"></script>
    <script src="{{ asset('/assets/js/liquid-fill-gauge.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    @yield('js')
    <script>
        function toggleSidebar() {
            var sidebar = document.querySelector('.sidebar');
            var bodyWrapper = document.querySelector('.body-wrapper');
            var header = document.querySelector('.app-header');
            var mainWrapper = document.getElementById('main-wrapper');

            sidebar.classList.toggle('collapsed');
            bodyWrapper.classList.toggle('sidebar-collapsed');
            header.classList.toggle('sidebar-collapsed');
            mainWrapper.classList.toggle('sidebar-collapsed');

            // Adjust widths based on the collapsed state
            if (sidebar.classList.contains('collapsed')) {
                bodyWrapper.style.marginLeft = '80px';
                bodyWrapper.style.width = 'calc(100% - 80px)';
                header.style.width = 'calc(100% - 80px)';
            } else {
                bodyWrapper.style.marginLeft = '200px'; // Sesuaikan dengan lebar sidebar Anda
                bodyWrapper.style.width = 'calc(100% - 200px)';
                header.style.width = 'calc(100% - 200px)';
            }

            // Trigger resize to update any other layout dependencies
            window.dispatchEvent(new Event('resize'));
        }

        // Modifikasi juga pada event listener DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            var sidebar = document.querySelector('.sidebar');
            var bodyWrapper = document.querySelector('.body-wrapper');
            var header = document.querySelector('.app-header');

            // Collapse the sidebar by default on mobile devices
            if (window.innerWidth < 768) {
                sidebar.classList.add('collapsed');
                bodyWrapper.classList.add('sidebar-collapsed');
                header.classList.add('sidebar-collapsed');

                bodyWrapper.style.marginLeft = '80px';
                bodyWrapper.style.width = 'calc(100% - 80px)';
                header.style.width = 'calc(100% - 80px)';
            } else {
                bodyWrapper.style.marginLeft = '200px';
                bodyWrapper.style.width = 'calc(100% - 200px)';
                header.style.width = 'calc(100% - 200px)';
            }

            updatePageTitle();

            // Add click event listeners to sidebar links
            const sidebarLinks = document.querySelectorAll('.sidebar a:not(.collapse-btn)');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const text = this.querySelector('span').textContent;
                    document.getElementById('pageTitle').textContent = text;
                });
            });
        });


        function updatePageTitle() {
            const currentPath = window.location.pathname;
            let pageTitle = 'Dashboard'; // default title

            // Map paths to titles
            const pathTitles = {
                '/': 'Dashboard',
                '/camera': 'Camera',
                // Add more mappings as needed
            };

            // Update title if path is found in mapping
            if (pathTitles[currentPath]) {
                pageTitle = pathTitles[currentPath];
            }

            document.getElementById('pageTitle').textContent = pageTitle;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const header = document.querySelector('.app-header');
            const contentContainer = document.querySelector('.content-container');

            // Fungsi untuk menangani scroll di mobile
            function handleMobileScroll() {
                // Hanya jalankan di mobile
                if (window.innerWidth < 768) {
                    const scrollPosition = window.pageYOffset;
                    const sidebarHeight = sidebar.offsetHeight;

                    // Saat scroll ke bawah
                    if (scrollPosition > 0) {
                        // Sidebar perlahan transparan/hilang
                        sidebar.style.opacity = Math.max(0, 1 - (scrollPosition / sidebarHeight));
                        sidebar.style.transform = `translateY(-${scrollPosition / 2}px)`;

                        // Header menjadi sticky
                        header.style.position = 'fixed';
                        header.style.top = '0';
                        header.style.width = '100%';
                        header.style.zIndex = '1000';
                        header.style.backgroundColor = '#F0F1F1';

                        // Tambah padding ke content container
                        contentContainer.style.paddingTop = '70px';
                    } else {
                        // Kembalikan ke kondisi awal
                        sidebar.style.opacity = 1;
                        sidebar.style.transform = 'translateY(0)';

                        header.style.position = 'static';
                        header.style.top = 'auto';
                        header.style.width = '100%';
                        header.style.zIndex = 'auto';

                        contentContainer.style.paddingTop = '0';
                    }
                }
            }

            // Tambahkan event listener scroll
            window.addEventListener('scroll', handleMobileScroll);

            // Tambahkan event listener resize
            window.addEventListener('resize', handleMobileScroll);

            // Inisialisasi pertama
            handleMobileScroll();
        });

        // Tambahkan CSS untuk transisi halus
        document.head.insertAdjacentHTML('beforeend', `
<style>
    @media (max-width: 767px) {
        .sidebar, .app-header, .content-container {
            transition: all 0.3s ease;
        }
    }
</style>
`);
    </script>
</body>

</html>
