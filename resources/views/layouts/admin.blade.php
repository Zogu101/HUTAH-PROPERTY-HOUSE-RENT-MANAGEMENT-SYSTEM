{{--
|--------------------------------------------------------------------------
| Admin Dashboard Layout
|--------------------------------------------------------------------------
| Uses the Lahomes admin template — same structure as landlord layout
| but with admin-specific sidebar navigation.
|
| Structure:
|   wrapper > header (topbar) + main-nav (sidebar) + page-content
|
| Assets: public/dashboard_assets/
--}}
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="dark" data-topbar-color="light">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Admin') — Hutah Admin</title>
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

    {{-- ================================================================
         TOPBAR
    ================================================================ --}}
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
                                       placeholder="Search users, properties..."
                                       autocomplete="off">
                                <i class="ri-search-line search-widget-icon"></i>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-center gap-1">
                        {{-- Dark mode toggle --}}
                        <div class="topbar-item">
                            <button type="button" class="topbar-button" id="light-dark-mode">
                                <i class="ri-moon-line fs-24 light-mode"></i>
                                <i class="ri-sun-line fs-24 dark-mode"></i>
                            </button>
                        </div>

                        {{-- Fullscreen --}}
                        <div class="dropdown topbar-item d-none d-lg-flex">
                            <button type="button" class="topbar-button" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line fs-24 fullscreen"></i>
                                <i class="ri-fullscreen-exit-line fs-24 quit-fullscreen"></i>
                            </button>
                        </div>

                        {{-- Admin user dropdown --}}
                        <div class="dropdown topbar-item">
                            <a type="button" class="topbar-button"
                               data-bs-toggle="dropdown">
                                <span class="d-flex align-items-center gap-2">
                                    {{-- Show uploaded photo if exists, else initials --}}
                                    @if(auth()->user()->profile_photo)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                             alt="{{ auth()->user()->name }}"
                                             class="rounded-circle"
                                             style="width:32px;height:32px;object-fit:cover;">
                                    @else
                                        <span class="avatar-sm rounded-circle bg-danger d-flex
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
                                <h6 class="dropdown-header">Admin Panel</h6>
                                <h6 class="dropdown-header">
                                    Welcome, {{ explode(' ', auth()->user()->name)[0] }}!
                                </h6>
                                <div class="dropdown-divider my-1"></div>
                                <a class="dropdown-item" href="{{ route('admin.profile') }}">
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

    {{-- ================================================================
         SIDEBAR
    ================================================================ --}}
    <div class="main-nav">
        <div class="logo-box">
            <a href="{{ route('admin.dashboard') }}" class="logo-dark">
                <img src="{{ asset('dashboard_assets/images/logo-sm.png') }}" class="logo-sm" alt="Hutah">
                <img src="{{ asset('dashboard_assets/images/logo-dark.png') }}" class="logo-lg" alt="Hutah">
            </a>
            <a href="{{ route('admin.dashboard') }}" class="logo-light">
                <img src="{{ asset('dashboard_assets/images/logo-sm.png') }}" class="logo-sm" alt="Hutah">
                <img src="{{ asset('dashboard_assets/images/logo-light.png') }}" class="logo-lg" alt="Hutah">
            </a>
        </div>

        <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
            <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
        </button>

        <div class="scrollbar" data-simplebar>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title">Overview</li>

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <span class="nav-icon"><i class="ri-dashboard-2-line"></i></span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Users</li>

                {{-- Landlords --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.landlords.*') ? 'active' : '' }}"
                       href="{{ route('admin.landlords.index') }}">
                        <span class="nav-icon"><i class="ri-community-line"></i></span>
                        <span class="nav-text">Landlords</span>
                    </a>
                </li>

                {{-- Tenants --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.tenants.*') ? 'active' : '' }}"
                       href="{{ route('admin.tenants.index') }}">
                        <span class="nav-icon"><i class="ri-user-3-line"></i></span>
                        <span class="nav-text">Tenants</span>
                    </a>
                </li>

                <li class="menu-title">Properties & Finance</li>

                {{-- All Properties --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}"
                       href="{{ route('admin.properties.index') }}">
                        <span class="nav-icon"><i class="ri-building-2-line"></i></span>
                        <span class="nav-text">Properties</span>
                    </a>
                </li>

                {{-- Transaction Log --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}"
                       href="{{ route('admin.transactions.index') }}">
                        <span class="nav-icon"><i class="ri-arrow-left-right-line"></i></span>
                        <span class="nav-text">Transactions</span>
                    </a>
                </li>

                <li class="menu-title">Management</li>

                {{-- Disputes --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.disputes.*') ? 'active' : '' }}"
                       href="{{ route('admin.disputes.index') }}">
                        <span class="nav-icon"><i class="ri-scales-3-line"></i></span>
                        <span class="nav-text">Disputes</span>
                        {{-- Unread badge --}}
                        @php $openDisputes = \App\Models\Dispute::where('status','open')->count(); @endphp
                        @if($openDisputes > 0)
                            <span class="badge bg-danger badge-pill text-end">{{ $openDisputes }}</span>
                        @endif
                    </a>
                </li>

                {{-- Announcements --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}"
                       href="{{ route('admin.announcements.index') }}">
                        <span class="nav-icon"><i class="ri-megaphone-line"></i></span>
                        <span class="nav-text">Announcements</span>
                    </a>
                </li>

                {{-- Platform Settings --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                       href="{{ route('admin.settings.index') }}">
                        <span class="nav-icon"><i class="ri-settings-4-line"></i></span>
                        <span class="nav-text">Settings</span>
                    </a>
                </li>

                {{-- Platform Amenities --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.amenities*') ? 'active' : '' }}"
                    href="{{ route('admin.amenities.index') }}">
                        <span class="nav-icon"><i class="ri-list-settings-line"></i></span>
                        <span class="nav-text">Amenities</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    {{-- ================================================================
         PAGE CONTENT
    ================================================================ --}}
    <div class="page-content">
        <div class="container-fluid">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="ri-check-double-line me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="ri-error-warning-line me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Page Title --}}
            @hasSection('breadcrumb')
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="mb-0 fw-semibold">@yield('page_title')</h4>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">Admin</a>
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
                <div class="row">
                    <div class="col-12 text-center">
                        &copy; {{ date('Y') }} <strong>Hutah</strong> — Super Admin Panel
                    </div>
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