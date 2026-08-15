<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    @yield('styles')

    <title>@yield('title', 'Welcome') — Hutah</title>
    <link href="{{ asset('images/favicon.ico') }}" rel="shortcut icon" type="image/x-icon">
</head>

<body class="bgc-f7">

    {{-- =========================================================
         GUEST LAYOUT
         Clean centered layout used for:
           - Login (/login)
           - Register (/register)
           - Email verification notice
           - Forgot password
           - Reset password
         No navbar, no footer — distraction-free auth pages.
    ========================================================= --}}

    <div class="preloader"></div>

    <div class="wrapper ovh">

        {{-- Top bar with logo and back to home link --}}
        <div class="d-flex align-items-center justify-content-between px-4 py-3"
             style="border-bottom: 1px solid #eee;">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/header-logo2.svg') }}" height="36" alt="Hutah">
            </a>
            <a href="{{ route('home') }}" class="text-muted fz14">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-0 rounded-0" role="alert">
                <div class="container">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-0 rounded-0" role="alert">
                <div class="container">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        {{-- Page content --}}
        <div class="body_content_wrapper">
            @yield('content')
        </div>

    </div>

    <script src="{{ asset('js/jquery-3.6.4.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    @yield('scripts')

</body>
</html>