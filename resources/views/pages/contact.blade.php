{{--
|--------------------------------------------------------------------------
| Contact Page
|--------------------------------------------------------------------------
| File: resources/views/pages/contact.blade.php
| Route: GET /contact → name('contact')
|        POST /contact → name('contact.send')
|
| SECTIONS:
|   1. Google Maps iframe (Lagos, Nigeria)
|   2. Contact form (left) + intro text (right)
|   3. Contact info cards (3 channels)
|   4. CTA banner
--}}
@extends('layouts.app')

@section('title', 'Contact Us — Hutah')
@section('meta_description', 'Get in touch with the Hutah support team. We are here to help landlords and tenants with any questions about the platform.')

@section('content')

{{-- Google Map — Lagos, Nigeria --}}
<section class="p-0" style="height:100vh">
    <iframe class="home8-map contact-page"
            loading="lazy"
            src="https://maps.google.com/maps?q=Lagos%2C%20Nigeria&t=m&z=12&output=embed&iwloc=near"
            title="Lagos, Nigeria"
            aria-label="Hutah — Lagos, Nigeria" style="height: 100vh">
    </iframe>
    
</section>

{{-- Contact Form + Intro --}}
<section style="height: screen">
    <div class="container">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb30" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb30" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row d-flex align-items-center">

            {{-- LEFT: Contact Form --}}
            <div class="col-lg-5 position-relative" >
                <div class="home8-contact-form default-box-shadow1 bdrs12 bdr1 p30 mb30-md bgc-white" >
                    <h4 class="form-title mb25">Have questions? Get in touch!</h4>

                    <form class="form-style1"
                          method="POST"
                          action="{{ route('contact.send') }}">
                        @csrf

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb20">
                                    <label class="heading-color ff-heading fw600 mb10"
                                           for="first_name">
                                        First Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           id="first_name"
                                           name="first_name"
                                           value="{{ old('first_name') }}"
                                           class="form-control {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                                           placeholder="John"
                                           required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb20">
                                    <label class="heading-color ff-heading fw600 mb10"
                                           for="last_name">
                                        Last Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           id="last_name"
                                           name="last_name"
                                           value="{{ old('last_name') }}"
                                           class="form-control {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                                           placeholder="Doe"
                                           required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb20">
                                    <label class="heading-color ff-heading fw600 mb10"
                                           for="email">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email', Auth::user()?->email) }}"
                                           class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                           placeholder="john@example.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb20">
                                    <label class="heading-color ff-heading fw600 mb10"
                                           for="subject">
                                        Subject
                                    </label>
                                    <input type="text"
                                           id="subject"
                                           name="subject"
                                           value="{{ old('subject') }}"
                                           class="form-control"
                                           placeholder="e.g. Problem with my payment">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb20">
                                    <label class="heading-color ff-heading fw600 mb10"
                                           for="message">
                                        Message <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="message"
                                              name="message"
                                              cols="30"
                                              rows="5"
                                              class="{{ $errors->has('message') ? 'is-invalid' : '' }}"
                                              placeholder="Tell us how we can help you..."
                                              required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="d-grid">
                                    <button type="submit" class="ud-btn btn-thm">
                                        Send Message <i class="fal fa-arrow-right-long"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            {{-- RIGHT: Intro Text --}}
            <div class="col-lg-5 offset-lg-2">
                <h2 class="mb30 text-capitalize" >
                    We'd love to<br class="d-none d-lg-block"> hear from you.
                </h2>
                <p class="text mb25">
                    Whether you have a question about a property, need help with your
                    account, want to report an issue, or just want to give us feedback —
                    our team is ready to help. 
                </p>
                <p class="text mb40">
                    We typically respond to all messages within 24 hours on business days.
                </p> 

                {{-- Quick contact details --}}
                <div class="list-style1">
                    <ul>
                        <li>
                            <i class="far fa-envelope text-white bgc-dark fz13"></i>
                            <a href="mailto:support@hutah.com">support@hutah.com</a>
                        </li>
                        <li>
                            <i class="fab fa-whatsapp text-white bgc-dark fz13"></i>
                            Available on WhatsApp Business
                        </li>
                        <li>
                            <i class="far fa-clock text-white bgc-dark fz13"></i>
                            Mon – Fri, 8am – 6pm WAT
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Contact Info Cards --}}
<section class="pt0 pb90 pb10-md">
    <div class="container">

        <div class="row">
            <div class="col-lg-6 m-auto wow fadeInUp" data-wow-delay="300ms">
                <div class="main-title text-center">
                    <h2 class="title">How to Reach Us</h2>
                    <p class="paragraph">
                        Multiple ways to get support from the Hutah team
                    </p>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- Email --}}
            <div class="col-sm-6 col-lg-4 wow fadeInLeft" data-wow-delay="0ms">
                <div class="iconbox-style8 text-center">
                    <div class="icon">
                        <span class="flaticon-email fz40"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Email Support</h4>
                        <p class="text mb-1">
                            Send us an email and we'll respond within 24 hours.
                        </p>
                        <h6 class="mb10">support@hutah.com</h6>
                        <a class="text-decoration-underline"
                           href="mailto:support@hutah.com">
                            Send Email
                        </a>
                    </div>
                </div>
            </div>

            {{-- Disputes (highlighted) --}}
            <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                <div class="iconbox-style8 active text-center">
                    <div class="icon">
                        <span class="flaticon-security fz40"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Dispute Resolution</h4>
                        <p class="text mb-1">
                            Landlord-tenant disputes are handled through our
                            in-platform dispute system.
                        </p>
                        <h6 class="mb10">disputes@hutah.com</h6>
                        @auth
                            <a class="text-decoration-underline"
                               href="{{ url('/') }}">
                                File a Dispute
                            </a>
                        @else
                            <a class="text-decoration-underline"
                               href="{{ route('login') }}">
                                Login to File Dispute
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Platform --}}
            <div class="col-sm-6 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                <div class="iconbox-style8 text-center">
                    <div class="icon">
                        <span class="flaticon-chat fz40"></span>
                    </div>
                    <div class="iconbox-content">
                        <h4 class="title">Social Media</h4>
                        <p class="text mb-1">
                            Follow us on social media for updates, tips, and
                            platform announcements.
                        </p>
                        <h6 class="mb10">@hutahhq</h6>
                        <a class="text-decoration-underline" href="#">
                            Follow on Instagram
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="our-cta pt-0">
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
                        <h2 class="cta-title">Browse Available Properties</h2>
                        <p class="cta-text mb-0">
                            Find your next home from our verified listings across Nigeria.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5 col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                    <div class="cta-btns-style1 d-block d-sm-flex
                                 align-items-center justify-content-lg-end">
                        <a href="{{ route('properties.index') }}"
                           class="ud-btn btn-transparent mr30 mr0-xs">
                            Browse Properties <i class="fal fa-arrow-right-long"></i>
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="ud-btn btn-dark">
                                Create Account
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection