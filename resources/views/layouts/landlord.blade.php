{{--
|--------------------------------------------------------------------------
| Landlord Layout — WITH LIVE NOTIFICATION BELL
|--------------------------------------------------------------------------
| Replace resources/views/layouts/landlord.blade.php with this file.
| The notification bell now shows real unread count from the DB.
--}}
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="dark" data-topbar-color="light">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') — Hutah Landlord</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('dashboard_assets/images/favicon.ico') }}">
    <link href="{{ asset('dashboard_assets/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard_assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard_assets/css/app.min.css') }}" rel="stylesheet">
    <script src="{{ asset('dashboard_assets/js/config.min.js') }}"></script>
    @stack('styles')
</head>
<body>
<div class="wrapper">

    <header>
        <div class="topbar">
            <div class="container-fluid">
                <div class="navbar-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="topbar-item">
                            <button type="button" class="button-toggle-menu topbar-button">
                                <i class="ri-menu-2-line fs-24"></i>
                            </button>
                        </div>
                        <form class="app-search d-none d-md-block me-auto">
                            <div class="position-relative">
                                <input type="search" class="form-control border-0"
                                       placeholder="Search..." autocomplete="off">
                                <i class="ri-search-line search-widget-icon"></i>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center gap-1">

                        <div class="topbar-item">
                            <button type="button" class="topbar-button" id="light-dark-mode">
                                <i class="ri-moon-line fs-24 light-mode"></i>
                                <i class="ri-sun-line fs-24 dark-mode"></i>
                            </button>
                        </div>

                        <div class="dropdown topbar-item d-none d-lg-flex">
                            <button type="button" class="topbar-button" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line fs-24 fullscreen"></i>
                                <i class="ri-fullscreen-exit-line fs-24 quit-fullscreen"></i>
                            </button>
                        </div>

                        {{-- ================================================
                             LIVE NOTIFICATION BELL
                        ================================================ --}}
                        @php
                            $unreadCount  = auth()->user()->unreadNotifications()->count();
                            $recentNotifs = auth()->user()->notifications()->latest()->take(5)->get();
                        @endphp

                        <div class="dropdown topbar-item">
                            <button type="button"
                                    class="topbar-button position-relative"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                <i class="ri-notification-3-line fs-24"></i>
                                @if($unreadCount > 0)
                                    <span class="position-absolute topbar-badge fs-10
                                                 translate-middle badge bg-danger rounded-pill">
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div class="dropdown-menu py-0 dropdown-lg dropdown-menu-end"
                                 style="min-width:360px;">

                                {{-- Bell header --}}
                                <div class="p-3 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h6 class="m-0 fs-16 fw-semibold">
                                            Notifications
                                            @if($unreadCount > 0)
                                                <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                                            @endif
                                        </h6>
                                        @if($unreadCount > 0)
                                            <form method="POST"
                                                  action="{{ route('notifications.mark-all-read') }}">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-link p-0 text-muted fz12 text-decoration-underline">
                                                    Mark all read
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                {{-- Notification list --}}
                                @if($recentNotifs->isEmpty())
                                    <div class="text-center py-4 text-muted">
                                        <i class="ri-notification-off-line fs-32 d-block mb-2"></i>
                                        No notifications yet
                                    </div>
                                @else
                                    @foreach($recentNotifs as $notif)
                                        @php
                                            $isUnread = is_null($notif->read_at);
                                            $data     = $notif->data;
                                            $icons    = [
                                                'payment'     => ['ri-money-dollar-circle-line', 'text-success'],
                                                'lease'       => ['ri-file-paper-2-line', 'text-primary'],
                                                'maintenance' => ['ri-tools-line', 'text-warning'],
                                                'message'     => ['ri-discuss-line', 'text-info'],
                                                'application' => ['ri-file-list-3-line', 'text-purple'],
                                                'system'      => ['ri-information-line', 'text-secondary'],
                                            ];
                                            $icon = $icons[$data['type'] ?? 'system'] ?? $icons['system'];
                                        @endphp
                                        <form method="POST"
                                              action="{{ route('notifications.mark-read', $notif->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="dropdown-item py-2 px-3 border-bottom text-start w-100
                                                           {{ $isUnread ? 'bg-primary bg-opacity-5' : '' }}"
                                                    style="white-space:normal;">
                                                <div class="d-flex gap-2 align-items-start">
                                                    <div class="avatar-sm flex-shrink-0 mt-1">
                                                        <span class="avatar-title bg-light rounded-circle {{ $icon[1] }}">
                                                            <i class="{{ $icon[0] }} fs-16"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <p class="mb-0 fw-semibold fz13 {{ $isUnread ? 'text-dark' : 'text-muted' }}">
                                                            {{ $data['title'] ?? '' }}
                                                        </p>
                                                        <p class="mb-0 fz12 text-muted">
                                                            {{ Str::limit($data['message'] ?? '', 60) }}
                                                        </p>
                                                        <p class="mb-0 fz11 text-muted mt-1">
                                                            {{ $notif->created_at->diffForHumans() }}
                                                        </p>
                                                    </div>
                                                    @if($isUnread)
                                                        <div class="flex-shrink-0 mt-1">
                                                            <span class="bg-primary rounded-circle d-inline-block"
                                                                  style="width:8px;height:8px;"></span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </button>
                                        </form>
                                    @endforeach
                                @endif

                                {{-- Footer --}}
                                <div class="text-center py-2 border-top">
                                    <a href="{{ route('notifications.index') }}"
                                       class="btn btn-primary btn-sm">
                                        View All <i class="ri-arrow-right-line ms-1"></i>
                                    </a>
                                </div>

                            </div>
                        </div>
                        {{-- END NOTIFICATION BELL --}}

                        {{-- User Dropdown --}}
                        <div class="dropdown topbar-item">
                            <a type="button" class="topbar-button"
                               data-bs-toggle="dropdown">
                                <span class="d-flex align-items-center gap-2">
                                    {{-- Show uploaded photo if exists, else show initial circle --}}
                                    @if(auth()->user()->profile_photo)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                             alt="{{ auth()->user()->name }}"
                                             class="rounded-circle object-fit-cover"
                                             style="width:32px;height:32px;object-fit:cover;">
                                    @else
                                        <span class="avatar-sm rounded-circle bg-primary d-flex
                                                     align-items-center justify-content-center
                                                     text-white fw-bold"
                                              style="width:32px;height:32px;font-size:14px;">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <span class="d-none d-lg-block fw-medium text-dark">
                                        {{ auth()->user()->name }}
                                    </span>
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">
                                    Welcome, {{ explode(' ', auth()->user()->name)[0] }}!
                                </h6>
                                <a class="dropdown-item" href="{{ route('landlord.profile') }}">
                                    <i class="ri-user-line align-middle me-2 fs-18"></i>
                                    My Profile
                                </a>
                                <div class="dropdown-divider my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <iconify-icon icon="solar:logout-3-broken" class="align-middle me-2 fs-18"></iconify-icon>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- SIDEBAR --}}
    <div class="main-nav">
        <div class="logo-box">
            <a href="{{ route('landlord.dashboard') }}" class="logo-dark">
                <img src="{{ asset('dashboard_assets/images/logo-sm.png') }}" class="logo-sm" alt="Hutah">
                <img src="{{ asset('dashboard_assets/images/logo-dark.png') }}" class="logo-lg" alt="Hutah">
            </a>
            <a href="{{ route('landlord.dashboard') }}" class="logo-light">
                <img src="{{ asset('dashboard_assets/images/logo-sm.png') }}" class="logo-sm" alt="Hutah">
                <img src="{{ asset('dashboard_assets/images/logo-light.png') }}" class="logo-lg" alt="Hutah">
            </a>
        </div>
        <button type="button" class="button-sm-hover">
            <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
        </button>
        <div class="scrollbar" data-simplebar>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title">Main</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.dashboard') ? 'active' : '' }}"
                       href="{{ route('landlord.dashboard') }}">
                        <span class="nav-icon"><i class="ri-dashboard-2-line"></i></span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-arrow {{ request()->routeIs('landlord.properties.*') ? '' : 'collapsed' }}"
                       href="#sidebarProperties" data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ request()->routeIs('landlord.properties.*') ? 'true' : 'false' }}">
                        <span class="nav-icon"><i class="ri-community-line"></i></span>
                        <span class="nav-text">Properties</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('landlord.properties.*') ? 'show' : '' }}"
                         id="sidebarProperties">
                        <ul class="nav sub-navbar-nav">
                            <li class="sub-nav-item">
                                <a class="sub-nav-link" href="{{ route('landlord.properties.index') }}">My Properties</a>
                            </li>
                            <li class="sub-nav-item">
                                <a class="sub-nav-link" href="{{ route('landlord.properties.create') }}">Add Property</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title">Tenants</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.applications.*') ? 'active' : '' }}"
                       href="{{ route('landlord.applications.index') }}">
                        <span class="nav-icon"><i class="ri-file-list-3-line"></i></span>
                        <span class="nav-text">Applications</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.leases.*') ? 'active' : '' }}"
                       href="{{ route('landlord.leases.index') }}">
                        <span class="nav-icon"><i class="ri-file-paper-2-line"></i></span>
                        <span class="nav-text">Leases</span>
                    </a>
                </li>

                <li class="menu-title">Financials</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.invoices.*') ? 'active' : '' }}"
                       href="{{ route('landlord.invoices.index') }}">
                        <span class="nav-icon"><i class="ri-receipt-line"></i></span>
                        <span class="nav-text">Invoices</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.expenses.*') ? 'active' : '' }}"
                       href="{{ route('landlord.expenses.index') }}">
                        <span class="nav-icon"><i class="ri-wallet-3-line"></i></span>
                        <span class="nav-text">Expenses</span>
                    </a>
                </li>

                {{-- Reports --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.reports*') ? 'active' : '' }}"
                    href="{{ route('landlord.reports.index') }}">
                        <span class="nav-icon"><i class="ri-bar-chart-2-line"></i></span>
                        <span class="nav-text">Financial Reports</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.payout*') ? 'active' : '' }}"
                        href="{{ route('landlord.payout.index') }}">
                        <span class="nav-icon"><i class="ri-bank-line"></i></span>
                        <span class="nav-text">Payouts</span>
                    </a>
                </li>

    



                <li class="menu-title">Communication</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.maintenance.*') ? 'active' : '' }}"
                       href="{{ route('landlord.maintenance.index') }}">
                        <span class="nav-icon"><i class="ri-tools-line"></i></span>
                        <span class="nav-text">Maintenance</span>
                    </a>
                </li>

                

            

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.messages.*') ? 'active' : '' }}"
                       href="{{ route('landlord.messages.index') }}">
                        <span class="nav-icon"><i class="ri-discuss-line"></i></span>
                        <span class="nav-text">Messages</span>
                    </a>
                </li>
{{-- <li class="nav-item">
                    <a href="{{ route('landlord.disputes.index') }}"
                    class="{{ request()->routeIs('landlord.disputes*') ? 'active' : '' }}">
                        <i class="flaticon-flag"></i> Disputes
                    </a>
                </li> --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landlord.disputes*') ? 'active' : '' }}"
                       href="{{ route('landlord.disputes.index') }}">
                        <span class="nav-icon"><i class="flaticon-flag"></i></span>
                        <span class="nav-text">Disputes</span>
                    </a>
                </li>

                <li class="menu-title">Account</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                       href="{{ route('landlord.profile') }}">
                        <span class="nav-icon"><i class="ri-user-line"></i></span>
                        <span class="nav-text">My Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('referrals.*') ? 'active' : '' }}"
                       href="{{ route('referrals.index') }}">
                        <span class="nav-icon"><i class="ri-gift-line"></i></span>
                        <span class="nav-text">Referrals</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    {{-- PAGE CONTENT --}}
    <div class="page-content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="ri-check-double-line me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @hasSection('breadcrumb')
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="mb-0 fw-semibold">@yield('page_title')</h4>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('landlord.dashboard') }}">Dashboard</a>
                                </li>
                                @yield('breadcrumb')
                            </ol>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
        <footer class="footer">
            <div class="container-fluid">
                <div class="col-12 text-center">
                    &copy; {{ date('Y') }} <strong>Hutah</strong>. All rights reserved.
                </div>
            </div>
        </footer>
    </div>

</div>
<script src="{{ asset('dashboard_assets/js/vendor.js') }}"></script>
<script src="{{ asset('dashboard_assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>