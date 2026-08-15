{{--
|--------------------------------------------------------------------------
| Homepage / Landing Page
|--------------------------------------------------------------------------
| File: resources/views/welcome.blade.php
|
| SECTIONS:
|   1. Hero Banner — full-screen search
|   2. Explore Property Types — quick filter links
|   3. How Hutah Works — 3 steps
|   4. Featured Properties — LIVE from database (available properties)
|   5. Why Hutah — about/features section
|   6. Platform Stats — live counts from DB
|   7. Call to Action — landlord registration prompt
|
| DATA PASSED FROM CONTROLLER (web.php route closure):
|   $featuredProperties — latest 6 available properties
|   $propertyCounts     — counts by type
|
| GUEST ACCESS:
|   All sections are fully visible to guests.
|   Property cards link to /properties/{id} (public route).
|   Apply Now redirects to login if not authenticated.
--}}

@extends('layouts.app')

@section('title', 'Hutah — Find Your Perfect Home in Nigeria')
@section('meta_description', "Nigeria's trusted property rental platform. Browse verified listings, apply online, pay rent, and manage your tenancy all in one place.")

@section('content')

{{-- =================================================================
     SECTION 1 — HERO BANNER
     Full-screen search hero with animated headline.
     The search form submits to /properties with the ?search= param.
================================================================= --}}
<section class="home-banner-style1 p0">
    <div class="home-style1">
        <div class="container">
            <div class="row">
                <div class="col-xl-11 mx-auto">
                    <div class="inner-banner-style1 text-center">

                        <h6 class="hero-sub-title animate-up-1">NIGERIA'S NO 1 RENTAL PLATFORM</h6>
                        <h2 class="hero-title animate-up-2">
                            Find Your Perfect Home in Nigeria
                        </h2>
                        <p class="hero-text fz15 animate-up-3">
                            Browse verified properties, apply online, and manage your
                            tenancy, all in one place.
                        </p>

                        {{--
                            Search Tabs
                            Both tabs submit to /properties with search term.
                            The "Rent" tab is the primary (active) tab.
                        --}}
                        <div class="advance-search-tab mt70 mt30-md mx-auto animate-up-3">
                            <ul class="nav nav-tabs p-0 m-0" id="heroTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tab-rent"
                                            type="button">
                                        Rent
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link"
                                            data-bs-toggle="tab"
                                            data-bs-target="#tab-all"
                                            type="button">
                                        All Properties
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="heroTabContent">

                                {{-- RENT TAB --}}
                                <div class="tab-pane fade show active" id="tab-rent">
                                    <div class="advance-content-style1">
                                        <form action="{{ route('properties.index') }}"
                                              method="GET"
                                              class="form-search position-relative">
                                            <div class="row">
                                                <div class="col-md-8 col-lg-9">
                                                    <div class="advance-search-field position-relative text-start">
                                                        <div class="box-search">
                                                            <span class="icon flaticon-home-1"></span>
                                                            <input class="form-control bgc-f7 bdrs12"
                                                                   type="text"
                                                                   name="search"
                                                                   placeholder="Search by state, city, or property name...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-lg-3">
                                                    <div class="d-flex align-items-center mt-3 mt-md-0">
                                                        <button class="advance-search-icon ud-btn btn-thm ms-4"
                                                                type="submit">
                                                            <span class="flaticon-search"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- ALL PROPERTIES TAB --}}
                                <div class="tab-pane fade" id="tab-all">
                                    <div class="advance-content-style1">
                                        <form action="{{ route('properties.index') }}"
                                              method="GET"
                                              class="form-search position-relative">
                                            <div class="row">
                                                <div class="col-md-8 col-lg-9">
                                                    <div class="advance-search-field position-relative text-start">
                                                        <div class="box-search">
                                                            <span class="icon flaticon-home-1"></span>
                                                            <input class="form-control bgc-f7 bdrs12"
                                                                   type="text"
                                                                   name="search"
                                                                   placeholder="Enter city, state or property name...">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-lg-3">
                                                    <div class="d-flex align-items-center mt-3 mt-md-0">
                                                        <button class="advance-search-icon ud-btn btn-thm ms-4"
                                                                type="submit">
                                                            <span class="flaticon-search"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                        {{-- End Search Tabs --}}

                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll indicator — bounces to draw attention --}}
        <a href="#explore-section">
            <div class="mouse_scroll animate-up-4">
                <img src="{{ asset('assets/images/about/home-scroll.png') }}" alt="scroll">
            </div>
        </a>

    </div>
</section>
{{-- End Hero --}}


{{-- =================================================================
     SECTION 2 — EXPLORE PROPERTY TYPES
     Quick-filter icon grid linking to /properties?type=X
     Uses the Homez owl-carousel slider for responsive layout.
================================================================= --}}
<section id="explore-section" class="pb90 pb30-md">
    <div class="container">

        <div class="row">
            <div class="col-lg-6">
                <div class="main-title wow fadeInUp" data-wow-delay="300ms">
                    <h2 class="title">Explore by Property Type</h2>
                    <p class="paragraph">Find the right home that fits your lifestyle and budget</p>
                </div>
            </div>
        </div>

        {{--
            explore-apartment-slider = Homez custom owl-carousel class.
            slider-5-grid = shows 5 items on desktop.
            Each item links to /properties filtered by type.
        --}}
        <div class="row">
            <div class="col-lg-12">
                <div class="explore-apartment-slider navi_pagi_top_right
                             slider-5-grid owl-carousel owl-theme wow fadeInUp"
                     data-wow-delay="300ms">

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'flat']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-home"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Flat</h6>
                                    <p class="text mb-0">Browse Flats</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'duplex']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-bird-house"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Duplex</h6>
                                    <p class="text mb-0">Browse Duplexes</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'bungalow']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-window"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Bungalow</h6>
                                    <p class="text mb-0">Browse Bungalows</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'self_contained']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-chat"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Self Contain</h6>
                                    <p class="text mb-0">Browse Studios</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'detached_house']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-garden"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Detached</h6>
                                    <p class="text mb-0">Browse Houses</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index', ['type' => 'room']) }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-corporation"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">Room</h6>
                                    <p class="text mb-0">Browse Rooms</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="item">
                        <a href="{{ route('properties.index') }}">
                            <div class="iconbox-style1">
                                <span class="icon flaticon-network"></span>
                                <div class="iconbox-content">
                                    <h6 class="title">All Types</h6>
                                    <p class="text mb-0">View All</p>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>
{{-- End Property Types --}}


{{-- =================================================================
     SECTION 3 — HOW HUTAH WORKS
     Three-step explainer for both tenants and landlords.
     iconbox-style2 with the "active" class highlights the middle card.
================================================================= --}}
<section class="pt0 pb90 pb10-md">
    <div class="container">

        <div class="row">
            <div class="col-lg-6 m-auto wow fadeInUp" data-wow-delay="300ms">
                <div class="main-title text-center">
                    <h2 class="title">How Hutah Works</h2>
                    <p class="paragraph">
                        Everything you need to rent or manage a property in 3 simple steps
                    </p>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- Step 1: Browse --}}
            <div class="col-sm-6 col-lg-4 wow fadeInLeft">
                <div class="iconbox-style2 text-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/icon/property-buy.svg') }}" alt="Browse">
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Browse Properties</h4>
                        <p class="text">
                            Search and filter verified rental listings across Nigeria.
                            View photos, amenities, rent terms, and property details.
                        </p>
                        <a href="{{ route('properties.index') }}" class="ud-btn btn-white2">
                            Find a Home <i class="fal fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Step 2: Apply (highlighted / active) --}}
            <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                <div class="iconbox-style2 active text-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/icon/property-rent.svg') }}" alt="Apply">
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Apply Online</h4>
                        <p class="text">
                            Submit your rental application directly through the platform.
                            Upload documents, track status, and get notified in real time.
                        </p>
                        @guest
                            <a href="{{ route('register') }}" class="ud-btn btn-white2">
                                Get Started <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @else
                            <a href="{{ route('properties.index') }}" class="ud-btn btn-white2">
                                Browse Now <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endguest
                    </div>
                </div>
            </div>

            {{-- Step 3: Manage --}}
            <div class="col-sm-6 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                <div class="iconbox-style2 text-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/icon/property-sell.svg') }}" alt="Manage">
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Manage Your Tenancy</h4>
                        <p class="text">
                            Pay rent online, download receipts, submit maintenance requests,
                            and message your landlord — all from one dashboard.
                        </p>
                        @guest
                            <a href="{{ route('register') }}" class="ud-btn btn-white2">
                                Create Account <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endguest
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- End How It Works --}}


{{-- =================================================================
     SECTION 4 — FEATURED PROPERTIES (LIVE FROM DATABASE)
     Shows the latest 6 available properties.
     These are real properties posted by landlords.
     Each card links to the public property detail page.
     Guests can browse freely — they only need to login to apply.
================================================================= --}}
<section class="bgc-f7">
    <div class="container">

        {{-- Section header --}}
        <div class="row align-items-center wow fadeInUp">
            <div class="col-lg-9">
                <div class="main-title2">
                    <h2 class="title">Available Properties</h2>
                    <p class="paragraph">
                        Verified rental listings across Nigeria — updated in real time
                    </p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="text-start text-lg-end mb-3">
                    <a class="ud-btn2" href="{{ route('properties.index') }}">
                        See All Properties <i class="fal fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="300ms">

                {{--
                    feature-listing-slider = Homez owl carousel for property cards.
                    navi_pagi_bottom_center = pagination dots at bottom center.
                    slider-3-grid = 3 cards per row on desktop.
                    owl-carousel owl-theme = required classes for Owl Carousel JS.
                --}}
                <div class="feature-listing-slider navi_pagi_bottom_center
                             slider-dib-sm slider-3-grid owl-carousel owl-theme">

                    @forelse($featuredProperties as $property)

                        {{-- Each property is a carousel item --}}
                        <div class="item">
                            <div class="listing-style1">

                                {{-- Property thumbnail with price overlay --}}
                                <div class="list-thumb">

                                    {{--
                                        getCoverPhotoUrl() returns the first uploaded photo
                                        or a placeholder if no photos exist.
                                        Clicking the image navigates to the property detail page.
                                    --}}
                                    <a href="{{ route('properties.show', $property) }}">
                                        <img class="w-100"
                                             src="{{ $property->getCoverPhotoUrl() }}"
                                             alt="{{ $property->title }}"
                                             style="height:230px;object-fit:cover;">
                                    </a>

                                    {{-- Price badge overlay --}}
                                    <div class="list-price">
                                        ₦{{ number_format($property->rent_amount, 0) }}
                                        / <span>{{ str_replace(
                                            ['monthly','quarterly','bi_annually','annually'],
                                            ['mo','qtr','6mo','yr'],
                                            $property->rent_frequency) }}</span>
                                    </div>

                                </div>
                                {{-- End thumbnail --}}

                                {{-- Property info card --}}
                                <div class="list-content">

                                    {{-- Title links to the public property detail page --}}
                                    <h6 class="list-title">
                                        <a href="{{ route('properties.show', $property) }}">
                                            {{ Str::limit($property->title, 45) }}
                                        </a>
                                    </h6>

                                    {{-- Location --}}
                                    <p class="list-text">
                                        <span class="flaticon-pin me-1"></span>
                                        {{ $property->city }}, {{ $property->state }}
                                    </p>

                                    {{-- Beds / Baths meta --}}
                                    <div class="list-meta d-flex align-items-center">
                                        @if($property->bedrooms == 0)
                                            <a href="{{ route('properties.show', $property) }}">
                                                <span class="flaticon-home-1"></span> Self-Contain
                                            </a>
                                        @else
                                            <a href="{{ route('properties.show', $property) }}">
                                                <span class="flaticon-bed"></span>
                                                {{ $property->bedrooms }} bed
                                            </a>
                                        @endif
                                        <a href="{{ route('properties.show', $property) }}">
                                            <span class="flaticon-shower"></span>
                                            {{ $property->bathrooms }} bath
                                        </a>
                                        @if($property->size)
                                            <a href="{{ route('properties.show', $property) }}">
                                                <span class="flaticon-expand"></span>
                                                {{ $property->size }} sqm
                                            </a>
                                        @endif
                                    </div>

                                    <hr class="mt-2 mb-2">

                                    {{-- Footer row: "For Rent" tag + action icons --}}
                                    <div class="list-meta2 d-flex justify-content-between align-items-center">
                                        <span class="for-what">For Rent</span>
                                        <div class="icons d-flex align-items-center">
                                            {{--
                                                View detail icon — always available to guests.
                                                Links to /properties/{id} (public route, no auth required).
                                            --}}
                                            <a href="{{ route('properties.show', $property) }}"
                                               title="View Property">
                                                <span class="flaticon-new-tab"></span>
                                            </a>

                                            {{--
                                                Apply icon — only shown to logged-in tenants.
                                                Guests see nothing here (they see the CTA in the
                                                property detail page instead).
                                            --}}
                                            @auth
                                                @if(Auth::user()->isTenant())
                                                    <a href="{{ route('applications.create', $property) }}"
                                                       title="Apply Now">
                                                        <span class="flaticon-document"></span>
                                                    </a>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>

                                </div>
                                {{-- End property info card --}}

                            </div>
                        </div>
                        {{-- End carousel item --}}

                    @empty
                        {{-- No properties yet — show placeholder message --}}
                        <div class="col-12 text-center py-5">
                            <i class="flaticon-home fz50 d-block mb20" style="color:#ccc;"></i>
                            <h4 class="dark-color mb10">No Properties Listed Yet</h4>
                            <p class="text mb20">
                                Be the first landlord to list a property on Hutah.
                            </p>
                            @guest
                                <a href="{{ route('register') }}" class="ud-btn btn-thm bdrs60">
                                    Register as Landlord
                                </a>
                            @endguest
                        </div>
                    @endforelse

                </div>
                {{-- End owl carousel --}}

            </div>
        </div>

    </div>
</section>
{{-- End Featured Properties --}}


{{-- =================================================================
     SECTION 5 — WHY HUTAH / ABOUT
     Left: text, bullet points, CTA
     Right: decorative image collage (uses Homez about image CSS)
================================================================= --}}
<section class="pt0 pb40-md">
    <div class="container">
        <div class="row">

            {{-- Left: text --}}
            <div class="col-lg-6 col-xl-4">
                <div class="about-box-1 pe-4 mt100 mt0-lg mb30-lg wow fadeInRight"
                     data-wow-delay="300ms">

                    <h2 class="title mb30">
                        Nigeria's Complete Rental Management Platform
                    </h2>
                    <p class="text mb25 fz15">
                        Hutah connects landlords and tenants with all the tools needed
                        to manage the full rental lifecycle — from listing to lease to payment
                        and beyond.
                    </p>

                    <div class="list-style1 mb50">
                        <ul>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                Verified property listings with photos
                            </li>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                Online rent payments via Paystack
                            </li>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                Auto-generated lease agreements & receipts
                            </li>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                Maintenance request tracking
                            </li>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                In-app landlord–tenant messaging
                            </li>
                            <li>
                                <i class="far fa-check text-white bgc-dark fz15"></i>
                                Late payment reminders & penalty automation
                            </li>
                        </ul>
                    </div>

                    @guest
                        <a href="{{ route('register') }}" class="ud-btn btn-white2">
                            Get Started Free <i class="fal fa-arrow-right-long"></i>
                        </a>
                    @endguest

                </div>
            </div>

            {{-- Right: image collage (Homez about image CSS positions these) --}}
            <div class="col-lg-9 col-xl-8 col-xxl-7 offset-xxl-1">
                <div class="position-relative mb35 mb0-sm wow fadeInLeft"
                     data-wow-delay="300ms">
                    <div class="img-box-1 list-inline-item me-0">
                        <img class="img-1"
                             src="{{ asset('assets/images/about/about-1.jpg') }}" alt="">
                    </div>
                    <div class="img-box-2 list-inline-item me-0">
                        <img class="img-1"
                             src="{{ asset('assets/images/about/about-2.jpg') }}" alt="">
                    </div>
                    <div class="img-box-3">
                        <img class="img-1 bounce-y"
                             src="{{ asset('assets/images/about/about-1.png') }}" alt="">
                    </div>
                    <div class="img-box-4">
                        <img class="img-1 spin-right"
                             src="{{ asset('assets/images/about/element-1.png') }}" alt="">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- End About --}}


{{-- =================================================================
     SECTION 6 — PLATFORM STATS
     Live numbers pulled directly from the database.
     funfact-style1 = Homez counter card style.
     wow = animated entrance on scroll (wow.min.js).
================================================================= --}}
<section class="pt0 pb90 pb30-md">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-6 text-center wow fadeInUp" data-wow-delay="300ms">
                <div class="main-title">
                    <h2 class="title">Hutah by the Numbers</h2>
                    <p class="paragraph">
                        Trusted by landlords and tenants across Nigeria
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6 col-lg-3 wow fadeInLeft">
                <div class="funfact-style1 text-center">
                    <div class="icon">
                        <span class="flaticon-home"></span>
                    </div>
                    <div class="details">
                        {{-- Live count from DB --}}
                        <h2 class="title">
                            {{ \App\Models\Property::where('status', 'available')->count() }}+
                        </h2>
                        <p class="text">Available Properties</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3 wow fadeInUp" data-wow-delay="100ms">
                <div class="funfact-style1 text-center">
                    <div class="icon">
                        <span class="flaticon-user"></span>
                    </div>
                    <div class="details">
                        <h2 class="title">
                            {{ \App\Models\User::where('role', 'landlord')->count() }}+
                        </h2>
                        <p class="text">Registered Landlords</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3 wow fadeInUp" data-wow-delay="200ms">
                <div class="funfact-style1 text-center">
                    <div class="icon">
                        <span class="flaticon-protection"></span>
                    </div>
                    <div class="details">
                        <h2 class="title">
                            {{ \App\Models\Lease::where('status', 'active')->count() }}+
                        </h2>
                        <p class="text">Active Leases</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3 wow fadeInRight" data-wow-delay="300ms">
                <div class="funfact-style1 text-center">
                    <div class="icon">
                        <span class="flaticon-invoice"></span>
                    </div>
                    <div class="details">
                        <h2 class="title">
                            ₦{{ number_format(
                                \App\Models\RentPayment::where('status','paid')->sum('amount_paid') / 1000000,
                                1
                            ) }}M+
                        </h2>
                        <p class="text">Rent Collected</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
{{-- End Stats --}}


{{-- =================================================================
     SECTION 7 — CALL TO ACTION (LANDLORD)
     Prompts landlords to register and list their property.
     cta-banner uses a light background with decorative spin elements.
     Shows different content if user is already a logged-in landlord.
================================================================= --}}
<section class="our-cta pt0">
    <div class="cta-banner bgc-f7 mx-auto maxw1600 pt120 pt60-md pb120 pb60-md
                 bdrs12 position-relative mx20-lg">

        {{-- Decorative spinning elements (CSS animation via Homez) --}}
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

                {{-- Left: CTA text --}}
                <div class="col-lg-7 col-xl-6 wow fadeInLeft">
                    <div class="cta-style1">
                        <h2 class="cta-title">Are You a Landlord?</h2>
                        <p class="cta-text">
                            List your property on Hutah and reach thousands of verified tenants
                            across Nigeria. Manage rent payments, maintenance requests, and leases
                            all from one smart dashboard.
                        </p>
                    </div>
                </div>

                {{-- Right: CTA buttons (role-aware) --}}
                <div class="col-lg-5 col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                    <div class="cta-btns-style1 d-block d-sm-flex
                                 align-items-center justify-content-lg-end">

                        @guest
                            {{-- Guest — show register + login --}}
                            <a href="{{ route('register') }}"
                               class="ud-btn btn-transparent mr30 mr0-xs">
                                Register as Landlord
                                <i class="fal fa-arrow-right-long"></i>
                            </a>
                            <a href="{{ route('login') }}" class="ud-btn btn-dark">
                                Login <i class="fal fa-arrow-right-long"></i>
                            </a>

                        @elseif(Auth::user()->isLandlord())
                            {{-- Logged-in landlord — go straight to add property --}}
                            <a href="{{ route('landlord.properties.create') }}"
                               class="ud-btn btn-transparent mr30 mr0-xs">
                                Add a Property
                                <i class="fal fa-arrow-right-long"></i>
                            </a>
                            <a href="{{ route('landlord.dashboard') }}"
                               class="ud-btn btn-dark">
                                My Dashboard
                                <i class="fal fa-arrow-right-long"></i>
                            </a>

                        @elseif(Auth::user()->isTenant())
                            {{-- Tenant — nudge to browse --}}
                            <a href="{{ route('properties.index') }}"
                               class="ud-btn btn-dark">
                                Browse Properties
                                <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endauth

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
{{-- End CTA --}}

@endsection