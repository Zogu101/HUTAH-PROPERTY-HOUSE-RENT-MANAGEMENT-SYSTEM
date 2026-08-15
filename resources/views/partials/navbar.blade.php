{{--
|--------------------------------------------------------------------------
| Navbar Partials — Modals, Hidden Sidebar, Overlay
|--------------------------------------------------------------------------
| File: resources/views/partials/navbar.blade.php
|
| Contains three components loaded on every public page:
|   1. rightside-hidden-bar — the slide-in side panel (Hutah navigation)
|   2. hiddenbar-body-ovelay — dark overlay when sidebar is open
|
| Note: The login/register modal has been REMOVED because we use
| dedicated /login and /register pages instead of a modal.
| The "filter-btn-right" hamburger in header.blade.php triggers this sidebar.
--}}

{{-- ================================================================
     HIDDEN SIDEBAR (Right side panel)
     Opened by clicking the hamburger icon (filter-btn-right) in header.
     Closed by clicking the overlay or the X button.
================================================================ --}}
<div class="rightside-hidden-bar">
    <div class="hsidebar-header">
        <div class="sidebar-close-icon">
            <span class="far fa-times"></span>
        </div>
        <h4 class="title">Hutah</h4>
    </div>

    <div class="hsidebar-content">
        <div class="hiddenbar_navbar_content">

            <div class="hiddenbar_navbar_menu">
                <ul class="navbar-nav">

                    {{-- Navigation links --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="flaticon-home me-2"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('properties.index') }}">
                            <i class="flaticon-search-1 me-2"></i> Browse Properties
                        </a>
                    </li>

                    @auth
                        {{-- Role-based navigation --}}
                        @if(Auth::user()->isLandlord())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('landlord.dashboard') }}">
                                    <i class="ri-dashboard-2-line me-2"></i> My Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('landlord.properties.create') }}">
                                    <i class="ri-add-circle-line me-2"></i> List a Property
                                </a>
                            </li>
                        @elseif(Auth::user()->isTenant())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('tenant.dashboard') }}">
                                    <i class="ri-dashboard-2-line me-2"></i> My Dashboard
                                </a>
                            </li>
                        @elseif(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="ri-settings-4-line me-2"></i> Admin Panel
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link" href="{{ auth()->check() ? (match(auth()->user()->role) { 'landlord' => route('landlord.profile'), 'super_admin' => route('admin.profile'), default => route('tenant.profile') }) : route('login') }}">
                                <i class="flaticon-user me-2"></i> My Profile
                            </a>
                        </li>

                        <li class="nav-item mt-2">
                            <form method="POST" action="{{ route('logout') }}" id="sidebarLogoutForm">
                                @csrf
                                <a class="nav-link text-danger"
                                   href="#"
                                   onclick="document.getElementById('sidebarLogoutForm').submit(); return false;">
                                    <i class="flaticon-logout me-2"></i> Logout
                                </a>
                            </form>
                        </li>

                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="flaticon-user me-2"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="ri-user-add-line me-2"></i> Register
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>

            {{-- Footer section of the sidebar --}}
            <div class="hiddenbar_footer position-relative bdrt1">
                <div class="row pt45 pb30 pl30">
                    <div class="col-12">
                        <div class="contact-info mb-3">
                            <p class="info-title dark-color">Support</p>
                            <h6 class="info-mail dark-color">
                                <a href="mailto:support@hutah.com">support@hutah.com</a>
                            </h6>
                        </div>
                    </div>
                </div>
                <div class="row pt30 pb30 bdrt1">
                    <div class="col-auto">
                        <div class="social-style-sidebar d-flex align-items-center pl30">
                            <h6 class="me-4 mb-0">Follow us</h6>
                            <a class="me-3" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="me-3" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="me-3" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="me-3" href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
{{-- END hidden sidebar --}}

{{-- Dark overlay that appears behind the open sidebar --}}
<div class="hiddenbar-body-ovelay"></div>