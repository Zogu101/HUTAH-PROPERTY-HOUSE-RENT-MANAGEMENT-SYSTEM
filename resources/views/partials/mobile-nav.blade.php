{{-- Mobile Navigation --}}
<div id="page" class="mobilie_header_nav stylehome1">
    <div class="mobile-menu">
        <div class="header innerpage-style">
            <div class="menu_and_widgets">
                <div class="mobile_menu_bar d-flex justify-content-between align-items-center">
                    <a class="menubar" href="#menu">
                        <img src="{{ asset('assets/images/mobile-dark-nav-icon.svg') }}" alt="Menu">
                    </a>
                    <a class="mobile_logo" href="{{ url('/') }}">
                        <img src="{{ asset('assets/images/header-logo2.svg') }}" alt="Homez Logo">
                    </a>
                    @auth
                        {{-- <a href="{{ route('profile.edit') }}"> --}}
                            <span class="icon fz18 far fa-user-circle"></span>
                        </a>
                    @else
                        <a href="{{ route('login') }}">
                            <span class="icon fz18 far fa-user-circle"></span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <nav id="menu">
        <ul>
            <li>
                <span>Home</span>
                <ul>
                    <li><a href="{{ url('/') }}">Home V1</a></li>
                    <li><a href="#">Home V2</a></li>
                    <li><a href="#">Home V3</a></li>
                    <li><a href="#">Home V4</a></li>
                    <li><a href="#">Home V5</a></li>
                    <li><a href="#">Home V6</a></li>
                    <li><a href="#">Home V7</a></li>
                    <li><a href="#">Home V8</a></li>
                    <li><a href="#">Home V9</a></li>
                    <li><a href="#">Home V10</a></li>
                </ul>
            </li>

            <li>
                <span>Property Listing</span>
                <ul>
                    <li>
                        <span>Listing Grid</span>
                        <ul>
                            <li><a href="#">Grid Default v1</a></li>
                            <li><a href="#">Grid Default v2</a></li>
                            <li><a href="#">Grid Full Width 3 Cols</a></li>
                            <li><a href="#">Grid Full Width 4 Cols</a></li>
                            <li><a href="#">Grid Full Width 2 Cols</a></li>
                            <li><a href="#">Grid Full Width 1 Cols v1</a></li>
                            <li><a href="#">Grid Full Width 1 Cols v2</a></li>
                            <li><a href="#">Banner Search v1</a></li>
                            <li><a href="#">Banner Search v2</a></li>
                        </ul>
                    </li>
                    <li>
                        <span>List Style</span>
                        <ul>
                            <li><a href="#">Style V1</a></li>
                            <li><a href="#">All List</a></li>
                        </ul>
                    </li>
                    <li>
                        <span>Listing Single</span>
                        <ul>
                            <li><a href="#">Single V1</a></li>
                            <li><a href="#">Single V2</a></li>
                            <li><a href="#">Single V3</a></li>
                            <li><a href="#">Single V4</a></li>
                            <li><a href="#">Single V5</a></li>
                            <li><a href="#">Single V6</a></li>
                            <li><a href="#">Single V7</a></li>
                            <li><a href="#">Single V8</a></li>
                            <li><a href="#">Single V9</a></li>
                            <li><a href="#">Single V10</a></li>
                        </ul>
                    </li>
                    <li>
                        <span>Map Style</span>
                        <ul>
                            <li><a href="#">Map Header</a></li>
                            <li><a href="#">Map V1</a></li>
                            <li><a href="#">Map V2</a></li>
                            <li><a href="#">Map V3</a></li>
                            <li><a href="#">Map V4</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li>
                <span>User Dashboard</span>
                <ul>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Message</a></li>
                    <li><a href="#">New Property</a></li>
                    <li><a href="#">My Properties</a></li>
                    <li><a href="#">My Favorites</a></li>
                    <li><a href="#">Saved Search</a></li>
                    <li><a href="#">Reviews</a></li>
                    <li><a href="#">My Package</a></li>
                    <li><a href="#">My Profile</a></li>
                </ul>
            </li>

            <li>
                <span>Blog</span>
                <ul>
                    <li><a href="#">List V1</a></li>
                    <li><a href="#">List V2</a></li>
                    <li><a href="#">List V3</a></li>
                    <li><a href="#">Single</a></li>
                </ul>
            </li>

            <li>
                <span>Pages</span>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Compare</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Faq</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                    <li><a href="#">404</a></li>
                    <li><a href="#">Invoices</a></li>
                    <li><a href="#">UI Elements</a></li>
                </ul>
            </li>

            <li class="px-3 mobile-menu-btn">
                <a href="#" class="ud-btn btn-thm text-white">
                    Submit Property<i class="fal fa-arrow-right-long"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>
