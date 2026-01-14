<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title')</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('/img/icon.png') }}" />
  <link rel="stylesheet" href="{{ asset('/assets/css/styles.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('/assets/css/alert.css') }}" />
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/modal.css') }}">
  @yield('style')
  <style>
    @font-face {
      font-family: rali;
      src: url('{{ asset('/rali.ttf') }}');
    }

    body {
      font-family: 'Lato', sans-serif;
      margin: 0;
      overflow-x: hidden; /* Prevent horizontal scrolling */
    }

    .page-wrapper {
      display: flex; /* Use flexbox for layout */
    }

    .body-wrapper {
      flex: 1; /* Allow the body wrapper to take remaining space */
      transition: margin-left 0.3s; /* Smooth transition for the content area */
    }

    /* Header styles */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      background-color: #f8f9fa; /* Light background for header */
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Optional shadow for header */
    }

    .dropdown-item {
      display: flex;
      align-items: center;
    }

    .dropdown-item i {
      margin-right: 10px; /* Space between icon and text */
    }
  </style>
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

    @include('partials.sidebar')

    <div class="body-wrapper" id="content-area">
      <!-- Header -->
      <header class="app-header" style="border: none;">
        <nav class="navbar navbar-expand-lg navbar-light">
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="{{ asset('/assets/images/profile/user-1.jpg') }}" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">{{ Auth::user()->username }}</p>
                    </a>
                    <a href="/logout" class="btn btn-outliv mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>

      <div class="container-fluid">
        <center>
          <div id="toast">
            <div class="checkicon"><i class="fas fa-check-square"></i></div>
            <span id="text"></span>
          </div>
        </center>

        @yield('content')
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
  <script src="{{ asset('/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
  <script src="{{ asset('/assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('/assets/js/d3-v3.min.js') }}"></script>
  <script src="{{ asset('/assets/js/liquid-fill-gauge.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

  @yield('js')

</body>
</html>
