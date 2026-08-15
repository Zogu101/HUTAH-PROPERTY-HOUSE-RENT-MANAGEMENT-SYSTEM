{{--
|--------------------------------------------------------------------------
| Public Header Navigation (Desktop)
|--------------------------------------------------------------------------
| File: resources/views/partials/header.blade.php
|
| This is the main navigation bar shown on all public-facing pages:
|   - Homepage (/)
|   - Property listings (/properties)
|   - Property detail (/properties/{id})
|   - Login / Register pages
|
| ROLES HANDLED:
|   - Guest       → sees Login + Register buttons
|   - Tenant      → sees "My Dashboard" link
|   - Landlord    → sees "My Dashboard" + "List Property" link
|   - Super Admin → sees "Admin Panel" link
|
| TEMPLATE: Homez header-nav structure kept exactly.
|   We just replaced the template demo links with real Hutah routes.
--}}

<header class="header-nav nav-homepage-style stricky main-menu">
    <nav class="posr">
        <div class="container posr menu_bdrt1">
            <div class="row align-items-center justify-content-between">

                {{-- ================================================
                     LEFT SIDE — Logo + Navigation Links
                ================================================ --}}
                <div class="col-auto">
                    <div class="d-flex align-items-center justify-content-between">

                        {{-- Logo --}}
                        <div class="logos mr40">
                            <a class="header-logo logo1" href="{{ url('/') }}">
                                <img src="{{ asset('assets/images/header-logo.svg') }}" alt="Hutah">
                            </a>
                            <a class="header-logo logo2" href="{{ url('/') }}">
                                <img src="{{ asset('assets/images/header-logo2.svg') }}" alt="Hutah">
                            </a>
                        </div>

                        {{--
                            Desktop Navigation Menu
                            ace-responsive-menu handles the horizontal layout and
                            hover dropdowns. Do NOT change data-menu-style.
                        --}}
                        <ul id="respMenu"
                            class="ace-responsive-menu"
                            data-menu-style="horizontal">

                            {{-- Home --}}
                            <li class="visible_list">
                                <a class="list-item {{ request()->is('/') ? 'active' : '' }}"
                                   href="{{ url('/') }}">
                                    <span class="title">Home</span>
                                </a>
                            </li>

                            {{-- Properties --}}
                            <li class="visible_list">
                                <a class="list-item {{ request()->is('properties*') ? 'active' : '' }}"
                                   href="{{ route('properties.index') }}">
                                    <span class="title">Properties</span>
                                </a>
                            </li>

                             {{-- About --}}
                            <li class="visible_list">
                                <a class="list-item {{ request()->is('properties*') ? 'active' : '' }}"
                                   href="{{ route('about') }}">
                                    <span class="title">About</span>
                                </a>
                            </li>
                            {{-- Contact --}}
                            <li class="visible_list">
                                <a class="list-item {{ request()->is('properties*') ? 'active' : '' }}"
                                   href="{{ route('contact') }}">
                                    <span class="title">Contact us</span>
                                </a>
                            </li>
                            {{-- FAQ --}}
                            <li class="visible_list">
                                <a class="list-item {{ request()->is('properties*') ? 'active' : '' }}"
                                   href="{{ route('faq') }}">
                                    <span class="title">FAQ</span>
                                </a>
                            </li>


                            {{-- Dashboard — changes based on role --}}
                            @auth
                                <li class="visible_list">
                                    @if(Auth::user()->isLandlord())
                                        <a class="list-item" href="{{ route('landlord.dashboard') }}">
                                            <span class="title">Dashboard</span>
                                        </a>
                                    @elseif(Auth::user()->isTenant())
                                        <a class="list-item" href="{{ route('tenant.dashboard') }}">
                                            <span class="title">Dashboard</span>
                                        </a>
                                    @elseif(Auth::user()->isAdmin())
                                        <a class="list-item" href="{{ route('admin.dashboard') }}">
                                            <span class="title">Admin Panel</span>
                                        </a>
                                    @endif
                                </li>
                            @endauth

                        </ul>
                        {{-- End nav menu --}}

                    </div>
                </div>
                {{-- End Left Side --}}

                {{-- ================================================
                     RIGHT SIDE — Auth Buttons
                ================================================ --}}
                <div class="col-auto">
                    <div class="d-flex align-items-center">

                        @auth
                            {{-- Logged in — show name + dashboard shortcut --}}
                            <a class="login-info d-flex align-items-center"
                               href="{{ Auth::user()->isLandlord()
                                    ? route('landlord.dashboard')
                                    : (Auth::user()->isAdmin()
                                        ? route('admin.dashboard')
                                        : route('tenant.dashboard')) }}">
                                {{-- Show uploaded photo if exists, else icon --}}
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                                         alt="{{ Auth::user()->name }}"
                                         class="rounded-circle me-2"
                                         style="width:28px;height:28px;object-fit:cover;">
                                @else
                                    <i class="far fa-user-circle fz16 me-2"></i>
                                @endif
                                <span class="d-none d-xl-block">{{ Auth::user()->name }}</span>
                            </a>

                            {{-- Landlord: Add Property button --}}
                            @if(Auth::user()->isLandlord())
                                <a class="ud-btn add-property menu-btn bdrs60 mx-2 mx-xl-4"
                                   href="{{ route('landlord.properties.create') }}">
                                    List Property <i class="fal fa-arrow-right-long"></i>
                                </a>
                            @endif

                        @else
                            {{-- Guest — show Login link --}}
                            <a class="login-info d-flex align-items-center"
                               href="{{ route('login') }}">
                                <i class="far fa-user-circle fz16 me-2"></i>
                                <span class="d-none d-xl-block">Login</span>
                            </a>

                            {{-- Register button --}}
                            <a class="ud-btn add-property menu-btn bdrs60 mx-2 mx-xl-4"
                               href="{{ route('register') }}">
                                Register <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endauth

                        {{--
                            Hidden sidebar toggle button.
                            Opens the rightside-hidden-bar (in partials/navbar.blade.php).
                            The JS in script.js handles the toggle.
                        --}}
                        <a class="sidemenu-btn filter-btn-right" href="#">
                            <img class="img-1"
                                 src="{{ asset('assets/images/icon/nav-icon-white.svg') }}"
                                 alt="menu">
                            <img class="img-2"
                                 src="{{ asset('assets/images/icon/nav-icon-dark.svg') }}"
                                 alt="menu">
                        </a>

                    </div>
                </div>
                {{-- End Right Side --}}

            </div>
        </div>
    </nav>
</header>