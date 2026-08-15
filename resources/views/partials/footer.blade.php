{{--
|--------------------------------------------------------------------------
| Site Footer
|--------------------------------------------------------------------------
| File: resources/views/partials/footer.blade.php
|
| Shown on all public-facing pages.
| Uses the Homez footer-style1 template structure.
| All demo links replaced with real Hutah routes.
--}}

<footer class="footer-style1 pt60 pb-0">
    <div class="container">
        <div class="row">

            {{-- ================================================
                 LEFT — Logo, Contact, Social
            ================================================ --}}
            <div class="col-lg-4">
                <div class="footer-widget mb-4 mb-lg-5">

                    {{-- Logo --}}
                    <a class="footer-logo" href="{{ url('/') }}">
                        <img class="mb40"
                             src="{{ asset('assets/images/header-logo.svg') }}"
                             alt="Hutah">
                    </a>

                    {{-- Short tagline --}}
                    <p class="fz15 mb30" style="color:#9b9b9b;line-height:1.7;">
                        Nigeria's complete property rental management platform.
                        Browse, apply, pay, and manage your tenancy all in one place.
                    </p>

                    {{-- Contact info --}}
                    <div class="row mb-4 mb-lg-5">
                        <div class="col-auto">
                            <div class="contact-info">
                                <p class="info-title">Customer Support</p>
                                <h6 class="info-phone">
                                    <a href="mailto:support@hutah.com">support@hutah.com</a>
                                </h6>
                            </div>
                        </div>
                    </div>

                    {{-- Social links --}}
                    <div class="social-widget">
                        <h6 class="text-white mb20">Follow us</h6>
                        <div class="social-style1">
                            <a href="#"><i class="fab fa-facebook-f list-inline-item"></i></a>
                            <a href="#"><i class="fab fa-twitter list-inline-item"></i></a>
                            <a href="#"><i class="fab fa-instagram list-inline-item"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in list-inline-item"></i></a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ================================================
                 MIDDLE — Quick Links
            ================================================ --}}
            <div class="col-lg-4 offset-lg-1">
                <div class="row footer-widget mb-4 mb-lg-5">

                    <div class="col-6">
                        <div class="link-style1 mb-3">
                            <h6 class="text-white mb25">For Tenants</h6>
                            <ul class="ps-0">
                                <li><a href="{{ route('properties.index') }}">Browse Properties</a></li>
                                <li><a href="{{ route('register') }}">Create Account</a></li>
                                <li><a href="{{ route('login') }}">Login</a></li>
                                @auth
                                    @if(Auth::user()->isTenant())
                                        <li><a href="{{ route('tenant.dashboard') }}">My Dashboard</a></li>
                                        <li><a href="{{ route('tenant.payments.history') }}">Pay Rent</a></li>
                                        <li><a href="{{ route('tenant.maintenance.index') }}">Maintenance</a></li>
                                    @endif
                                @endauth
                            </ul>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="link-style1 mb-3">
                            <h6 class="text-white mb25">For Landlords</h6>
                            <ul class="ps-0">
                                <li><a href="{{ route('register') }}">List a Property</a></li>
                                <li><a href="{{ route('login') }}">Login</a></li>
                                @auth
                                    @if(Auth::user()->isLandlord())
                                        <li><a href="{{ route('landlord.dashboard') }}">My Dashboard</a></li>
                                        <li><a href="{{ route('landlord.properties.create') }}">Add Property</a></li>
                                        <li><a href="{{ route('landlord.leases.index') }}">Manage Leases</a></li>
                                    @endif
                                @endauth
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ================================================
                 RIGHT — Newsletter
            ================================================ --}}
            <div class="col-lg-3">
                <div class="footer-widget mb-4 mb-lg-5">

                    <div class="mailchimp-widget mb-4 mb-lg-5">
                        <h6 class="title text-white mb10">Stay Updated</h6>
                        <p class="fz14 mb20" style="color:#9b9b9b;">
                            Get notified about new properties and platform updates.
                        </p>
                        <form class="mailchimp-style1" action="#" method="POST">
                            @csrf
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Your Email"
                                   required>
                            <button type="submit">Subscribe</button>
                        </form>
                    </div>

                    {{-- Platform stats --}}
                    <div class="row g-3">
                        <div class="col-6 text-center">
                            <h4 class="text-white fw600 mb5">
                                {{ \App\Models\Property::where('status','available')->count() }}+
                            </h4>
                            <p style="color:#9b9b9b;font-size:12px;">Properties</p>
                        </div>
                        <div class="col-6 text-center">
                            <h4 class="text-white fw600 mb5">
                                {{ \App\Models\User::where('role','landlord')->count() }}+
                            </h4>
                            <p style="color:#9b9b9b;font-size:12px;">Landlords</p>
                        </div>
                        <div class="col-6 text-center">
                            <h4 class="text-white fw600 mb5">
                                {{ \App\Models\User::where('role','tenant')->count() }}+
                            </h4>
                            <p style="color:#9b9b9b;font-size:12px;">Tenants</p>
                        </div>
                        <div class="col-6 text-center">
                            <h4 class="text-white fw600 mb5">
                                {{ \App\Models\Lease::where('status','active')->count() }}+
                            </h4>
                            <p style="color:#9b9b9b;font-size:12px;">Active Leases</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- Copyright Bar --}}
    <div class="container white-bdrt1 py-4">
        <div class="row">
            <div class="col-sm-6">
                <div class="text-center text-lg-start">
                    <p class="copyright-text text-gray ff-heading">
                        &copy; {{ date('Y') }} <strong>Hutah</strong>
                        &mdash; Property & House Rent Management Platform
                    </p>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="text-center text-lg-end">
                    <p class="footer-menu ff-heading text-gray">
                        <a class="text-gray" href="#">Privacy Policy</a>
                        &middot;
                        <a class="text-gray" href="#">Terms of Use</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</footer>

{{-- Scroll to top button — script.js handles the show/hide on scroll --}}
<a class="scrollToHome" href="#"><i class="fas fa-angle-up"></i></a>