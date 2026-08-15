{{--
|--------------------------------------------------------------------------
| Email Verification Notice
|--------------------------------------------------------------------------
| Shown immediately after registration.
| The user cannot access their dashboard until they click the
| verification link sent to their email.
|
| WHAT THIS PAGE DOES:
|   - Tells the user to check their email
|   - Allows them to resend the verification email
|   - Resend is rate-limited to 3 times per hour (set in routes/web.php)
|   - Shows a success message when resend is triggered
|   - Allows logout if they registered with the wrong email
--}}
@extends('layouts.app')

@section('title', 'Verify Your Email — Hutah')

@section('content')

<section class="our-compare pt60 pb60">

    <img src="{{ asset('assets/images/icon/login-page-icon.svg') }}"
         alt=""
         class="login-bg-icon wow fadeInLeft"
         data-wow-delay="300ms">

    <div class="container">
        <div class="row wow fadeInRight" data-wow-delay="300ms">
            <div class="col-lg-6">

                <div class="log-reg-form signup-modal form-style1 bgc-white p50 p30-sm default-box-shadow2 bdrs12">

                    {{-- Header --}}
                    <div class="text-center mb40">
                        <a href="{{ route('home') }}">
                            <img class="mb25"
                                 src="{{ asset('assets/images/header-logo2.svg') }}"
                                 alt="Hutah">
                        </a>

                        {{-- Email icon --}}
                        <div class="mb20">
                            <span style="font-size: 60px; line-height: 1;">📧</span>
                        </div>

                        <h2>Check Your Email</h2>
                        <p class="text">
                            We sent a verification link to
                            <strong>{{ Auth::user()->email }}</strong>.
                            Click the link in the email to activate your account.
                        </p>
                    </div>

                    {{--
                    | Resend success message.
                    | Shows when the user clicks "Resend Verification Email".
                    | Set in routes/web.php via: ->with('status', 'verification-link-sent')
                    --}}
                    @if(session('status') === 'verification-link-sent')
                        <div class="alert alert-success bdrs8 mb25 text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            A new verification email has been sent to your inbox.
                            Please check your spam folder if you don't see it.
                        </div>
                    @endif

                    {{-- Resend form --}}
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <div class="d-grid mb20">
                            <button type="submit" class="ud-btn btn-thm">
                                <i class="fas fa-paper-plane me-2"></i>
                                Resend Verification Email
                            </button>
                        </div>
                    </form>

                    {{-- Helper info --}}
                    <div class="bdrs8 p15 mb20"
                         style="background: #f8f9fa; border: 1px solid #eee;">
                        <p class="fz13 text-muted mb-1">
                            <i class="fas fa-info-circle me-2 text-thm"></i>
                            <strong>Did not receive the email?</strong>
                        </p>
                        <ul class="fz13 text-muted mb-0 ps-3">
                            <li>Check your spam or junk folder</li>
                            <li>Make sure you entered the correct email</li>
                            <li>Wait a few minutes and try resending</li>
                            <li>Resending is limited to 3 times per hour</li>
                        </ul>
                    </div>

                    <div class="hr_content mb20">
                        <hr>
                        <span class="hr_top_text">OR</span>
                    </div>

                    {{--
                    | Logout — in case the user registered with the wrong email.
                    | They can log out, register again with the correct email.
                    --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <div class="d-grid">
                            <button type="submit"
                                    class="ud-btn btn-white fw400">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Log Out & Use Different Email
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection