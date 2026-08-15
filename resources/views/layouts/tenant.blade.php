{{--
|--------------------------------------------------------------------------
| Tenant Layout — Hutah
|--------------------------------------------------------------------------
| File: resources/views/layouts/tenant.blade.php
|
| ROUTE NAMES (tenant group prefix = 'tenant.'):
|   tenant.dashboard           tenant.applications.index
|   tenant.applications.show   tenant.lease.show
|   tenant.payments.history    tenant.invoices.index
|   tenant.maintenance.index   tenant.maintenance.create
|   tenant.messages.inbox      tenant.disputes.create
|   tenant.profile             notifications.index
|   referrals.index            logout
|   properties.index
--}}
<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ace-responsive-menu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ud-custom-spacing.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashbord_navitaion.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    <title>@yield('title', 'Tenant Dashboard') — Hutah</title>
    <link href="{{ asset('assets/images/favicon.ico') }}" rel="shortcut icon" type="image/x-icon">

    @stack('styles')

    <style>
        /* ── Notification bell dropdown ─────────────────────────────── */
        .hutah-notif-dropdown {
            position: absolute; right: 0; top: 100%;
            width: 340px; background: #fff;
            border: 1px solid #e8e8e8; border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            z-index: 9999; display: none;
        }
        .hutah-notif-dropdown.show { display: block; }
        .hutah-notif-item {
            padding: 11px 15px;
            border-bottom: 1px solid #f5f5f5;
            cursor: pointer; width: 100%; text-align: left;
            background: transparent; border-left: none;
            border-right: none; border-top: none;
        }
        .hutah-notif-item:hover { background: #f9f9f9; }
        .hutah-notif-item.unread { background: #f0f4ff; }
        .notif-bell-wrapper { position: relative; display: inline-block; }
        .notif-badge {
            position: absolute; top: -4px; right: -7px;
            background: #e74c3c; color: #fff; border-radius: 50%;
            width: 17px; height: 17px; font-size: 10px;
            display: flex; align-items: center;
            justify-content: center; font-weight: 700;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="preloader"></div>

    {{-- ================================================================
         HEADER
    ================================================================ --}}
    <header class="header-nav nav-innerpage-style menu-home4 dashboard_header main-menu">
        <nav class="posr">
            <div class="container-fluid pr30 pr15-xs pl30 posr menu_bdrt1">
                <div class="row align-items-center justify-content-between">

                    {{-- Left: Logo + Sidebar toggle --}}
                    <div class="col-6 col-lg-auto">
                        <div class="text-center text-lg-start d-flex align-items-center">
                            <div class="dashboard_header_logo position-relative me-2 me-xl-5">
                                <a href="{{ route('tenant.dashboard') }}" class="logo">
                                    <img src="{{ asset('assets/images/header-logo2.svg') }}"
                                         alt="Hutah">
                                </a>
                            </div>
                            <div class="fz20 ms-2 ms-xl-5">
                                <a href="#"
                                   class="dashboard_sidebar_toggle_icon text-thm1 vam">
                                    <img src="{{ asset('assets/images/dark-nav-icon.svg') }}" alt="">
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Right: Bell + User dropdown --}}
                    <div class="col-6 col-lg-auto">
                        <div class="text-center text-lg-end header_right_widgets">
                            <ul class="mb0 d-flex justify-content-center
                                       justify-content-sm-end p-0 align-items-center">

                                {{-- ── Notification Bell ─────────────────── --}}
                                @php
                                    $unreadCount  = auth()->user()->unreadNotifications()->count();
                                    $recentNotifs = auth()->user()->notifications()->latest()->take(5)->get();
                                @endphp

                                <li class="d-none d-sm-block me-2">
                                    <div class="notif-bell-wrapper" id="notifBellWrapper">
                                        <button type="button"
                                                id="notifBellBtn"
                                                class="border-0 bg-transparent text-center p-1"
                                                style="font-size:22px;color:#666;">
                                            <span class="flaticon-bell"></span>
                                            @if($unreadCount > 0)
                                                <span class="notif-badge">
                                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                                </span>
                                            @endif
                                        </button>

                                        <div class="hutah-notif-dropdown" id="notifDropdown">
                                            {{-- Dropdown header --}}
                                            <div class="d-flex align-items-center
                                                         justify-content-between p-3"
                                                 style="border-bottom:1px solid #eee;">
                                                <span class="fw600 dark-color fz14">
                                                    Notifications
                                                    @if($unreadCount > 0)
                                                        <span class="badge rounded-pill ms-1"
                                                              style="background:#e74c3c;font-size:11px;">
                                                            {{ $unreadCount }}
                                                        </span>
                                                    @endif
                                                </span>
                                                @if($unreadCount > 0)
                                                    <form method="POST"
                                                          action="{{ route('notifications.mark-all-read') }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="border-0 bg-transparent
                                                                       text fz12 p-0"
                                                                style="text-decoration:underline;
                                                                       cursor:pointer;color:#666;">
                                                            Mark all read
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>

                                            {{-- Items --}}
                                            @if($recentNotifs->isEmpty())
                                                <div class="text-center py-4 text-muted fz13">
                                                    <span class="flaticon-bell d-block fz30 mb-2"
                                                          style="color:#ccc;"></span>
                                                    No notifications yet
                                                </div>
                                            @else
                                                @foreach($recentNotifs as $notif)
                                                    @php
                                                        $isUnread = is_null($notif->read_at);
                                                        $data     = $notif->data;
                                                    @endphp
                                                    <form method="POST"
                                                          action="{{ route('notifications.mark-read', $notif->id) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="hutah-notif-item
                                                                       {{ $isUnread ? 'unread' : '' }}">
                                                            <p class="fw600 dark-color mb-0 fz13">
                                                                {{ $data['title'] ?? '' }}
                                                            </p>
                                                            <p class="text mb-0 fz12">
                                                                {{ Str::limit($data['message'] ?? '', 60) }}
                                                            </p>
                                                            <p class="text mb-0 fz11 mt-1"
                                                               style="color:#aaa;">
                                                                {{ $notif->created_at->diffForHumans() }}
                                                            </p>
                                                        </button>
                                                    </form>
                                                @endforeach
                                            @endif

                                            {{-- Footer --}}
                                            <div class="text-center py-2"
                                                 style="border-top:1px solid #eee;">
                                                <a href="{{ route('notifications.index') }}"
                                                   class="ud-btn btn-thm2 bdrs60 btn-sm fz12">
                                                    View All
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                {{-- END Bell --}}

                                {{-- ── User Dropdown ─────────────────────── --}}
                                <li class="user_setting">
                                    <div class="dropdown">
                                        <a class="btn p-0" href="#" data-bs-toggle="dropdown">
                                            @if(auth()->user()->profile_photo)
                                                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                                     alt="{{ auth()->user()->name }}"
                                                     style="width:38px !important;
                                                            height:38px !important;
                                                            border-radius:50% !important;
                                                            object-fit:cover !important;
                                                            display:inline-block !important;
                                                            vertical-align:middle !important;
                                                            border:2px solid #e56a00;">
                                            @else
                                                <span style="display:inline-flex !important;
                                                             align-items:center !important;
                                                             justify-content:center !important;
                                                             width:38px !important;
                                                             height:38px !important;
                                                             min-width:38px !important;
                                                             border-radius:50% !important;
                                                             background:#e56a00 !important;
                                                             color:#fff !important;
                                                             font-weight:700 !important;
                                                             font-size:15px !important;
                                                             line-height:1 !important;">
                                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                                </span>
                                            @endif
                                        </a>
                                        <div class="dropdown-menu">
                                            <div class="user_setting_content">
                                                <div class="px-3 pb-2 border-bottom mb-2">
                                                    <p class="fw600 mb-0 dark-color">
                                                        {{ auth()->user()->name }}
                                                    </p>
                                                    <p class="fz13 text mb-0">
                                                        {{ auth()->user()->email }}
                                                    </p>
                                                </div>

                                                <p class="fz15 fw400 ff-heading mb20">MAIN</p>
                                                <a class="dropdown-item"
                                                   href="{{ route('tenant.dashboard') }}">
                                                    <i class="flaticon-discovery mr10"></i>Dashboard
                                                </a>
                                                <a class="dropdown-item"
                                                   href="{{ route('tenant.applications.index') }}">
                                                    <i class="flaticon-document mr10"></i>My Applications
                                                </a>
                                                <a class="dropdown-item"
                                                   href="{{ route('tenant.messages.inbox') }}">
                                                    <i class="flaticon-chat-1 mr10"></i>Messages
                                                </a>

                                                <p class="fz15 fw400 ff-heading mt30">ACCOUNT</p>
                                                {{-- FIX: use tenant.profile not profile.show --}}
                                                <a class="dropdown-item"
                                                   href="{{ route('tenant.profile') }}">
                                                    <i class="flaticon-user mr10"></i>My Profile
                                                </a>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="dropdown-item text-danger
                                                                   border-0 bg-transparent
                                                                   w-100 text-start">
                                                        <i class="flaticon-logout mr10"></i>Logout
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                {{-- END User Dropdown --}}

                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </nav>
    </header>
    {{-- END HEADER --}}

    {{-- ================================================================
         DASHBOARD CONTENT WRAPPER
    ================================================================ --}}
    <div class="dashboard_content_wrapper">
        <div class="dashboard dashboard_wrapper pr30 pr0-xl">

            {{-- ============================================================
                 SIDEBAR — Desktop only
            ============================================================ --}}
            <div class="dashboard__sidebar d-none d-lg-block">
                <div class="dashboard_sidebar_list">

                    {{-- MAIN --}}
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.dashboard') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.dashboard') ? '-is-active' : '' }}">
                            <i class="flaticon-discovery mr15"></i>Dashboard
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <a href="{{ route('properties.index') }}"
                           class="items-center
                                  {{ request()->routeIs('properties.*') ? '-is-active' : '' }}">
                            <i class="flaticon-search-1 mr15"></i>Browse Properties
                        </a>
                    </div>

                    {{-- MY TENANCY --}}
                    <p class="fz15 fw400 ff-heading mt30">MY TENANCY</p>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.applications.index') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.applications.*') ? '-is-active' : '' }}">
                            <i class="flaticon-document mr15"></i>My Applications
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.lease.show') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.lease.*') ? '-is-active' : '' }}">
                            <i class="flaticon-contract mr15"></i>My Lease
                        </a>
                    </div>

                    {{-- PAYMENTS --}}
                    <p class="fz15 fw400 ff-heading mt30">PAYMENTS</p>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.payments.history') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.payments.*') ? '-is-active' : '' }}">
                            <i class="flaticon-protection mr15"></i>Rent Payments
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.invoices.index') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.invoices.*') ? '-is-active' : '' }}">
                            <i class="flaticon-invoice mr15"></i>Invoices
                        </a>
                    </div>

                    {{-- SUPPORT --}}
                    <p class="fz15 fw400 ff-heading mt30">SUPPORT</p>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.maintenance.index') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.maintenance.*') ? '-is-active' : '' }}">
                            <i class="flaticon-repair mr15"></i>Maintenance
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.messages.inbox') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.messages.*') ? '-is-active' : '' }}">
                            <i class="flaticon-chat-1 mr15"></i>Messages
                        </a>
                    </div>
                    {{-- FIX: use sidebar_list_item div, NOT <li class="nav-item"> --}}
                    <div class="sidebar_list_item">
                        <a href="{{ route('tenant.disputes.create') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.disputes.*') ? '-is-active' : '' }}">
                            <i class="flaticon-flag mr15"></i>Disputes
                        </a>
                    </div>

                    {{-- ACCOUNT --}}
                    <p class="fz15 fw400 ff-heading mt30">ACCOUNT</p>
                    <div class="sidebar_list_item">
                        {{-- FIX: tenant.profile not profile.show --}}
                        <a href="{{ route('tenant.profile') }}"
                           class="items-center
                                  {{ request()->routeIs('tenant.profile*') ? '-is-active' : '' }}">
                            <i class="flaticon-user mr15"></i>My Profile
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <a href="{{ route('referrals.index') }}"
                           class="items-center
                                  {{ request()->routeIs('referrals.*') ? '-is-active' : '' }}">
                            <i class="flaticon-gift mr15"></i>Referrals
                        </a>
                    </div>
                    <div class="sidebar_list_item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="items-center border-0 bg-transparent
                                           p-0 w-100 text-start"
                                    style="cursor:pointer;">
                                <i class="flaticon-logout mr15"></i>Logout
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            {{-- END SIDEBAR --}}

            {{-- ============================================================
                 MAIN CONTENT
            ============================================================ --}}
            <div class="dashboard__main pl0-md">
                <div class="dashboard__content bgc-f7">

                    {{-- Flash messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mx-4 mt-3">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show mx-4 mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Mobile Navigation Dropdown --}}
                    <div class="row pb10">
                        <div class="col-lg-12">
                            <div class="dashboard_navigationbar d-block d-lg-none">
                                <div class="dropdown">
                                    <button onclick="myFunction()" class="dropbtn">
                                        <i class="fa fa-bars pr10"></i> Dashboard Navigation
                                    </button>
                                    <ul id="myDropdown" class="dropdown-content">
                                        <li>
                                            <a href="{{ route('tenant.dashboard') }}">
                                                <i class="flaticon-discovery mr10"></i>Dashboard
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('properties.index') }}">
                                                <i class="flaticon-search-1 mr10"></i>Browse Properties
                                            </a>
                                        </li>
                                        <li>
                                            <p class="fz15 fw400 ff-heading mt20 pl30 mb0">
                                                MY TENANCY
                                            </p>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.applications.index') }}">
                                                <i class="flaticon-document mr10"></i>My Applications
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.lease.show') }}">
                                                <i class="flaticon-contract mr10"></i>My Lease
                                            </a>
                                        </li>
                                        <li>
                                            <p class="fz15 fw400 ff-heading mt20 pl30 mb0">
                                                PAYMENTS
                                            </p>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.payments.history') }}">
                                                <i class="flaticon-protection mr10"></i>Rent Payments
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.invoices.index') }}">
                                                <i class="flaticon-invoice mr10"></i>Invoices
                                            </a>
                                        </li>
                                        <li>
                                            <p class="fz15 fw400 ff-heading mt20 pl30 mb0">
                                                SUPPORT
                                            </p>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.maintenance.index') }}">
                                                <i class="flaticon-repair mr10"></i>Maintenance
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.messages.inbox') }}">
                                                <i class="flaticon-chat-1 mr10"></i>Messages
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.disputes.create') }}">
                                                <i class="flaticon-flag mr10"></i>Disputes
                                            </a>
                                        </li>
                                        <li>
                                            <p class="fz15 fw400 ff-heading mt20 pl30 mb0">
                                                ACCOUNT
                                            </p>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.profile') }}">
                                                <i class="flaticon-user mr10"></i>My Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('referrals.index') }}">
                                                <i class="flaticon-gift mr10"></i>Referrals
                                            </a>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit"
                                                        class="border-0 bg-transparent
                                                               text-start w-100"
                                                        style="padding:8px 0 8px 30px;">
                                                    <i class="flaticon-logout mr10"></i>Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END Mobile Nav --}}

                    {{-- Page content --}}
                    @yield('content')

                </div>
                {{-- END dashboard__content --}}

                <footer class="dashboard_footer pt30 pb10">
                    <div class="container">
                        <div class="row items-center justify-content-center
                                    justify-content-md-between">
                            <div class="col-auto">
                                <p class="text">
                                    &copy; {{ date('Y') }} Hutah — All rights reserved
                                </p>
                            </div>
                            <div class="col-auto">
                                <p class="text">
                                    <a href="{{ route('about') }}">About</a>
                                    &nbsp;&middot;&nbsp;
                                    <a href="{{ route('contact') }}">Contact</a>
                                    &nbsp;&middot;&nbsp;
                                    <a href="{{ route('faq') }}">FAQ</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
            {{-- END dashboard__main --}}

        </div>
    </div>
    {{-- END dashboard_content_wrapper --}}

    <a class="scrollToHome" href="#"><i class="fas fa-angle-up"></i></a>
</div>
{{-- END .wrapper --}}

{{-- ================================================================
     SCRIPTS
================================================================ --}}
<script src="{{ asset('assets/js/jquery-3.6.4.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-migrate-3.0.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.mmenu.all.js') }}"></script>
<script src="{{ asset('assets/js/ace-responsive-menu.js') }}"></script>
<script src="{{ asset('assets/js/chart.min.js') }}"></script>
<script src="{{ asset('assets/js/chart-custome.js') }}"></script>
<script src="{{ asset('assets/js/jquery-scrolltofixed-min.js') }}"></script>
<script src="{{ asset('assets/js/dashboard-script.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

<script>
// Notification bell toggle
document.addEventListener('DOMContentLoaded', function () {
    const btn      = document.getElementById('notifBellBtn');
    const dropdown = document.getElementById('notifDropdown');
    const wrapper  = document.getElementById('notifBellWrapper');

    if (btn && dropdown && wrapper) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });
        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    }
});
</script>

@stack('scripts')
</body>
</html>