<!DOCTYPE html>
<html class="loading" lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-textdirection="ltr">
<!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="description" content="{{ config_app('app_description', 'WMS Application') }}" />
    <meta name="keywords" content="{{ config_app('app_keywords', 'WMS, Warehouse Management System') }}" />
    <meta name="author" content="{{ config_app('app_author', 'WMS') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config_app('app_name', 'WMS') }} - @yield('title','Home')</title>
    <link href="{{ asset("assets/offline/montserrat.css") }}" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('app-assets/images/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('app-assets/images/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('app-assets/images/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('app-assets/images/favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('app-assets/images/favicon/site.webmanifest') }}" />

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/charts/apexcharts.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/extensions/toastr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/feather-icons/feather-icons.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/colors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/components.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/bordered-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/themes/semi-dark-layout.css') }}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/dashboard-ecommerce.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/charts/chart-apex.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/extensions/ext-component-toastr.css') }}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom.css') }}">
    <!-- END: Custom CSS-->

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset("assets/offline/sweetalert2.min.css") }}">

    <!-- Select2 CSS -->
    <link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
    <link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
    
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ asset("assets/offline/font-awesome.min.css") }}" integrity="sha512-iOc5iTkILmYB8c01bOT4yqsjUym6Rjno95zwplQPdXzI+JTwukB7iioq9wuIUAs6d1PJosMIV4o/6MB1+eX/fA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary: {{ config_app('primary_color', '#7367f0') }};
        }
        .main-menu.menu-light .navigation > li ul .active {
            background: #048001 !important;
            box-shadow: 0 0 10px 1px rgba(4, 128, 1, 0.7) !important;
            border-radius: 4px;
            z-index: 1;
        }
    </style>

    @stack('css')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->
<body class="vertical-layout vertical-menu-modern navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="">
    @include('layouts.partials.navbar')
    @include('layouts.partials.sidebar')

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                @yield('header')
            </div>
            <div class="content-body">
                @yield('content')
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    @include('layouts.partials.footer')

    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/chart.min.js') }}"></script>
    <script src="{{ asset('app-assets/vendors/js/feather-icons/feather-icons.min.js') }}"></script>
    <!-- jQuery UI for autocomplete -->
    <script src="{{ asset("assets/offline/jquery-ui.min.js") }}"></script>
    <link rel="stylesheet" href="{{ asset("assets/offline/jquery-ui.css") }}">
    <!-- END: Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('app-assets/js/core/app.js') }}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Custom JS-->
    <script src="{{ asset('assets/js/custom.js') }}?v={{ time() }}"></script>
    <!-- END: Custom JS-->

    <!-- SweetAlert2 JS -->
    <script src="{{ asset("assets/offline/sweetalert2.min.js") }}"></script>

    <!-- Stack JS (untuk chart dashboard, dsb) -->
    @stack('js')
    
    <!-- Stack Scripts (untuk inquiry, dsb) -->
    @stack('scripts')

    <!-- Feather icon inisialisasi -->
    <script>
      $(document).ready(function() {
        // Initialize Feather icons when DOM is ready
        if (typeof feather !== 'undefined') {
          feather.replace({ width: 14, height: 14 });
        }
      });
      
      $(window).on('load', function() {
        // Re-initialize Feather icons after all content is loaded
        if (typeof feather !== 'undefined') {
          feather.replace({ width: 14, height: 14 });
        }
      });
    </script>

    <!-- Global AJAX Authentication Error Handler -->
    <script>
      $(document).ready(function() {
        // Prevent accidental redirects to API endpoints
        function isValidRedirectUrl(url) {
          // List of valid redirect URLs (not API endpoints)
          var validUrls = [
            '/home',
            '/dashboard',
            '/',
            '{{ route("home") }}',
            '{{ route("login") }}'
          ];
          
          // Check if URL is an API endpoint (contains /api/ or ends with common API patterns)
          var apiPatterns = [
            '/api/',
            '/notifications/unread-count',
            '/notifications/recent',
            '/data',
            '/count',
            '/status'
          ];
          
          // If it's an API endpoint, it's not a valid redirect
          for (var i = 0; i < apiPatterns.length; i++) {
            if (url.includes(apiPatterns[i])) {
              return false;
            }
          }
          
          return true;
        }
        
        // Override window.location.href to prevent redirects to API endpoints
        var originalLocationHref = Object.getOwnPropertyDescriptor(window.location, 'href');
        if (originalLocationHref && originalLocationHref.configurable) {
          Object.defineProperty(window.location, 'href', {
            set: function(url) {
              if (isValidRedirectUrl(url)) {
                originalLocationHref.set.call(this, url);
              } else {
                console.warn('Prevented redirect to API endpoint:', url);
                // Redirect to home instead
                originalLocationHref.set.call(this, '{{ route("home") }}');
              }
            },
            get: originalLocationHref.get
          });
        }
        
        // Setup global AJAX error handler for authentication errors
        $(document).ajaxError(function(event, xhr, settings, thrownError) {
          // Handle 401 Unauthorized and 403 Forbidden responses
          if (xhr.status === 401 || xhr.status === 403) {
            try {
              var response = JSON.parse(xhr.responseText);
              
              // If response contains redirect URL, validate it first
              if (response.redirect && isValidRedirectUrl(response.redirect)) {
                window.location.href = response.redirect;
                return;
              }
              
              // If response contains error message, show it
              if (response.message) {
                Swal.fire({
                  title: 'Authentication Required',
                  text: response.message,
                  icon: 'warning',
                  confirmButtonText: 'Login',
                  allowOutsideClick: false,
                  allowEscapeKey: false
                }).then(function() {
                  window.location.href = '{{ route("login") }}';
                });
                return;
              }
            } catch (e) {
              // If JSON parsing fails, handle as regular error
            }
            
            // Default behavior for 401/403 errors
            Swal.fire({
              title: 'Session Expired',
              text: 'Your session has expired. Please login again.',
              icon: 'warning',
              confirmButtonText: 'Login',
              allowOutsideClick: false,
              allowEscapeKey: false
            }).then(function() {
              window.location.href = '{{ route("login") }}';
            });
          }
        });
        
        // Setup global AJAX success handler to check for authentication issues
        $(document).ajaxSuccess(function(event, xhr, settings) {
          // Check if response contains authentication error indicators
          if (xhr.responseText && xhr.responseText.includes('User is not logged in')) {
            Swal.fire({
              title: 'Authentication Required',
              text: 'Please login to access this resource.',
              icon: 'warning',
              confirmButtonText: 'Login',
              allowOutsideClick: false,
              allowEscapeKey: false
            }).then(function() {
              window.location.href = '{{ route("login") }}';
            });
          }
        });
      });
    </script>
</body>
<!-- END: Body-->
</html>
