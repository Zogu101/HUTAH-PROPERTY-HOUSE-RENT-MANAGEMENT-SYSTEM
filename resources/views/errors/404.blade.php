{{--
|--------------------------------------------------------------------------
| 404 Error Page
|--------------------------------------------------------------------------
| File: resources/views/errors/404.blade.php
|
| Laravel automatically uses this view for 404 errors.
| Uses the Homez our-error section with erro_code + error_title classes.
| The SVG image path points to the Homez assets folder.
|
| NOTE: This file goes in resources/views/errors/ (not pages/).
| Laravel automatically serves it for any 404 response.
--}}
@extends('layouts.app')

@section('title', '404 — Page Not Found | Hutah')

@section('content')

{{-- 404 Error Section --}}
<section class="our-error">
    <div class="container">
        <div class="row align-items-center">

            {{-- Left: Animated SVG illustration --}}
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                <div class="animate_content text-center text-xl-start">
                    <div class="animate_thumb">
                        <img class="w-100"
                             src="{{ asset('assets/images/icon/error-page-img.svg') }}"
                             alt="Page not found">
                    </div>
                </div>
            </div>

            {{-- Right: Error message + CTA --}}
            <div class="col-xl-5 offset-xl-1 wow fadeInLeft" data-wow-delay="300ms">
                <div class="error_page_content mt80 mt50-lg text-center text-xl-start">

                    {{-- Large "404" display --}}
                    <div class="erro_code">
                        <span class="text-thm">40</span>4
                    </div>

                    <div class="h2 error_title">
                        Oops! It looks like you're lost.
                    </div>

                    <p class="text fz15 mb40">
                        The page you're looking for doesn't exist or has been moved.
                        Let's get you back on track.
                    </p>

                    {{-- Action buttons --}}
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-xl-start">

                        <a href="{{ url('/') }}" class="ud-btn btn-dark">
                            Go to Homepage <i class="fal fa-arrow-right-long"></i>
                        </a>

                        <a href="{{ route('properties.index') }}"
                           class="ud-btn btn-white2">
                            Browse Properties
                        </a>

                    </div>

                    {{-- Quick links for common pages --}}
                    <div class="mt40">
                        <p class="text fz14 mb15">Or try one of these:</p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-xl-start">
                            <a href="{{ route('about') }}"
                               class="badge bdrs60 px-3 py-2 fz13"
                               style="background:#f5f5f5;color:#555;text-decoration:none;">
                                About
                            </a>
                            <a href="{{ route('faq') }}"
                               class="badge bdrs60 px-3 py-2 fz13"
                               style="background:#f5f5f5;color:#555;text-decoration:none;">
                                FAQ
                            </a>
                            <a href="{{ route('contact') }}"
                               class="badge bdrs60 px-3 py-2 fz13"
                               style="background:#f5f5f5;color:#555;text-decoration:none;">
                                Contact
                            </a>
                            <a href="{{ route('login') }}"
                               class="badge bdrs60 px-3 py-2 fz13"
                               style="background:#f5f5f5;color:#555;text-decoration:none;">
                                Login
                            </a>
                            @guest
                                <a href="{{ route('register') }}"
                                   class="badge bdrs60 px-3 py-2 fz13"
                                   style="background:#f5f5f5;color:#555;text-decoration:none;">
                                    Register
                                </a>
                            @endguest
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection