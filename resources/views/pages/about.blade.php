{{--
|--------------------------------------------------------------------------
| About Page
|--------------------------------------------------------------------------
| File: resources/views/pages/about.blade.php
| Route: GET /about → name('about')
|
| SECTIONS:
|   1. Breadcrumb banner
|   2. Mission statement + feature highlights
|   3. Full-width about image
|   4. Platform stats (live from DB)
|   5. How Hutah works (3 feature boxes)
|   6. CTA banner
--}}
@extends('layouts.app')

@section('title', 'About Hutah — Nigeria\'s Rental Management Platform')
@section('meta_description', 'Learn about Hutah — our mission to simplify property rental management for landlords and tenants across Nigeria.')

@section('content')

{{-- Breadcrumb --}}
<section class="breadcumb-section2 p-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcumb-style1">
                    <h2 class="title">About Hutah</h2>
                    <div class="breadcumb-list">
                        <a href="{{ url('/') }}">Home</a>
                        <a href="#">About Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission Statement --}}
<section class="our-about pb90">
    <div class="container">
        <div class="row wow fadeInUp" data-wow-delay="300ms">

            {{-- Left: headline --}}
            <div class="col-lg-6">
                <h2>We're on a Mission to Simplify<br class="d-none d-lg-block">
                    Property Rental in Nigeria.</h2>
            </div>

            {{-- Right: body copy + feature highlights --}}
            <div class="col-lg-6">
                <p class="text mb25">
                    Hutah was built to solve a real problem — managing rental properties
                    in Nigeria is complicated, disconnected, and stressful for both
                    landlords and tenants. We created one platform to handle everything
                    from listing to lease to payment and beyond.
                </p>
                <p class="text mb55">
                    Whether you're a landlord managing multiple properties or a tenant
                    looking for your next home, Hutah gives you the tools to handle
                    the full rental lifecycle in one place — securely, transparently,
                    and efficiently.
                </p>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="why-chose-list style3">
                            <div class="list-one mb30">
                                <span class="list-icon flex-shrink-0 flaticon-home mb20"></span>
                                <div class="list-content flex-grow-1">
                                    <h6 class="mb-1">Verified Listings</h6>
                                    <p class="text mb-0 fz14">
                                        Every property on Hutah is posted by a
                                        registered and verified landlord.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-chose-list style3">
                            <div class="list-one mb30">
                                <span class="list-icon flex-shrink-0 flaticon-secure-payment mb20"></span>
                                <div class="list-content flex-grow-1">
                                    <h6 class="mb-1">Secure Payments</h6>
                                    <p class="text mb-0 fz14">
                                        Rent is paid securely via Paystack with
                                        auto-generated PDF receipts.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-chose-list style3">
                            <div class="list-one mb30">
                                <span class="list-icon flex-shrink-0 flaticon-contract mb20"></span>
                                <div class="list-content flex-grow-1">
                                    <h6 class="mb-1">Digital Lease Agreements</h6>
                                    <p class="text mb-0 fz14">
                                        Lease agreements are generated automatically
                                        and downloadable as PDF any time.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-chose-list style3">
                            <div class="list-one mb30">
                                <span class="list-icon flex-shrink-0 flaticon-repair mb20"></span>
                                <div class="list-content flex-grow-1">
                                    <h6 class="mb-1">Maintenance Tracking</h6>
                                    <p class="text mb-0 fz14">
                                        Tenants submit issues online. Landlords
                                        manage and resolve them with full history.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Full-width Banner Image --}}
<section class="our-about pt-0">
    <div class="container">
        <div class="row wow fadeInUp" data-wow-delay="300ms">
            <div class="col-lg-12">
                <div class="about-page-img">
                    <img class="w-100"
                         src="{{ asset('assets/images/about/about-page-banner.jpg') }}"
                         alt="Hutah platform">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Live Platform Stats --}}
<section class="pt-0">
    <div class="container">
        <div class="row justify-content-center wow fadeInUp" data-wow-delay="300ms">

            <div class="col-md-3 col-sm-6">
                <div class="funfact_one text-center">
                    <div class="details">
                        <ul class="ps-0 mb-0 d-flex justify-content-center">
                            <li>
                                <div class="timer">
                                    {{ \App\Models\Property::where('status','available')->count() }}
                                </div>
                            </li>
                            <li><span>+</span></li>
                        </ul>
                        <p class="text mb-0">Available Properties</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="funfact_one text-center">
                    <div class="details">
                        <ul class="ps-0 mb-0 d-flex justify-content-center">
                            <li>
                                <div class="timer">
                                    {{ \App\Models\User::where('role','landlord')->count() }}
                                </div>
                            </li>
                            <li><span>+</span></li>
                        </ul>
                        <p class="text mb-0">Registered Landlords</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="funfact_one text-center">
                    <div class="details">
                        <ul class="ps-0 mb-0 d-flex justify-content-center">
                            <li>
                                <div class="timer">
                                    {{ \App\Models\User::where('role','tenant')->count() }}
                                </div>
                            </li>
                            <li><span>+</span></li>
                        </ul>
                        <p class="text mb-0">Happy Tenants</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="funfact_one text-center">
                    <div class="details">
                        <ul class="ps-0 mb-0 d-flex justify-content-center">
                            <li>
                                <div class="timer">
                                    {{ \App\Models\Lease::where('status','active')->count() }}
                                </div>
                            </li>
                            <li><span>+</span></li>
                        </ul>
                        <p class="text mb-0">Active Leases</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- How Hutah Works (CTA-style boxes) --}}
<section class="pt-0 pb80 pb50-md">
    <div class="container">
        <div class="row wow fadeInUp" data-wow-delay="300ms">
            <div class="col-lg-9 mx-auto text-center">
                <div class="main-title2">
                    <h2 class="title">What We Offer</h2>
                    <p class="paragraph">
                        A complete suite of tools for landlords and tenants
                    </p>
                </div>
            </div>
        </div>
        <div class="row wow fadeInUp" data-wow-delay="300ms">

            {{-- For Tenants --}}
            <div class="col-md-6 col-lg-4 mb30">
                <div class="iconbox-style2 text-center h-100">
                    <div class="icon">
                        <span class="flaticon-user fz50"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">For Tenants</h4>
                        <p class="text">
                            Browse verified listings, submit applications, sign digital leases,
                            pay rent online, raise maintenance requests, and message your
                            landlord — all from one dashboard.
                        </p>
                        <a href="{{ route('register') }}" class="ud-btn btn-white2">
                            Register as Tenant <i class="fal fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- For Landlords --}}
            <div class="col-md-6 col-lg-4 mb30">
                <div class="iconbox-style2 active text-center h-100">
                    <div class="icon">
                        <span class="flaticon-home fz50"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">For Landlords</h4>
                        <p class="text">
                            List properties with photos, manage applications, auto-generate
                            leases, track rent payments with reminders, create invoices,
                            handle maintenance, and manage multiple tenants effortlessly.
                        </p>
                        <a href="{{ route('register') }}" class="ud-btn btn-white2">
                            List a Property <i class="fal fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Platform --}}
            <div class="col-md-6 col-lg-4 mb30">
                <div class="iconbox-style2 text-center h-100">
                    <div class="icon">
                        <span class="flaticon-security fz50"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Secure Platform</h4>
                        <p class="text">
                            All transactions go through Paystack with bank-level encryption.
                            Every lease, receipt, and payment record is stored and accessible
                            any time. Your data is always safe with us.
                        </p>
                        <a href="{{ route('properties.index') }}" class="ud-btn btn-white2">
                            Browse Properties <i class="fal fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="our-cta">
    <div class="cta-banner bgc-f7 mx-auto maxw1600 pt120 pt60-md pb120 pb60-md
                 bdrs12 position-relative mx20-lg">
        <div class="img-box-5">
            <img class="img-1 spin-right"
                 src="{{ asset('assets/images/about/element-1.png') }}" alt="">
        </div>
        <div class="img-box-6">
            <img class="img-1 spin-left"
                 src="{{ asset('assets/images/about/element-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-xl-6 wow fadeInLeft">
                    <div class="cta-style1">
                        <h2 class="cta-title">Ready to get started?</h2>
                        <p class="cta-text mb-0">
                            Join thousands of landlords and tenants managing their
                            rentals on Hutah today.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5 col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                    <div class="cta-btns-style1 d-block d-sm-flex
                                 align-items-center justify-content-lg-end">
                        @guest
                            <a href="{{ route('register') }}"
                               class="ud-btn btn-transparent mr30 mr0-xs">
                                Create Account <i class="fal fa-arrow-right-long"></i>
                            </a>
                            <a href="{{ route('properties.index') }}" class="ud-btn btn-dark">
                                Browse Properties
                            </a>
                        @else
                            <a href="{{ Auth::user()->isLandlord()
                                    ? route('landlord.dashboard')
                                    : route('tenant.dashboard') }}"
                               class="ud-btn btn-dark">
                                Go to Dashboard <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection