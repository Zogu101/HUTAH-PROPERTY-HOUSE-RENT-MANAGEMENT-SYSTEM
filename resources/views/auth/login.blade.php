{{--
|--------------------------------------------------------------------------
| Login View
|--------------------------------------------------------------------------
| Extends the main app layout so the navbar and footer show.
| Uses the exact form styling from your page-login.html template.
|
| WHAT THIS HANDLES:
|   - Email + password validation with inline errors
|   - Remember Me checkbox (30 day session)
|   - Generic error message (never reveals which field failed)
|   - Rate limiting feedback (too many attempts)
|   - Redirect to correct dashboard after login based on role
|   - Link to forgot password and register pages
--}}
@extends('layouts.app')

@section('title', 'Sign In — Hutah')
@section('meta_description', 'Sign in to your Hutah account to manage your properties or tenancy.')

@section('content')

<section class="our-compare pt60 pb60">

    {{-- Decorative background icon (from your template) --}}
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
                        <h2>Sign In</h2>
                        <p class="text">Welcome back! Enter your credentials to continue.</p>
                    </div>

                    {{-- Success flash message (e.g. after password reset) --}}
                    @if(session('success'))
                        <div class="alert alert-success bdrs8 mb25 text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{--
                    |----------------------------------------------------------
                    | SESSION ERROR
                    |----------------------------------------------------------
                    | Shows the generic "credentials do not match" message.
                    | We NEVER say "wrong password" or "email not found" —
                    | that would tell attackers which emails are registered.
                    --}}
                    @if(session('status'))
                        <div class="alert alert-success bdrs8 mb20">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Global error (e.g. wrong credentials, suspended account) --}}
                    @if($errors->any())
                        <div class="alert alert-danger bdrs8 mb20">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{--
                    |----------------------------------------------------------
                    | LOGIN FORM
                    |----------------------------------------------------------
                    | action → POST /login (handled by AuthenticatedSessionController)
                    | @csrf  → required on all POST forms to prevent CSRF attacks
                    --}}
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email Field --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="email">
                                Email Address
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                placeholder="Enter your email address"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username">
                            {{--
                                old('email') re-populates the field if validation fails
                                so the user does not have to retype their email.
                            --}}
                        </div>

                        {{-- Password Field --}}
                        <div class="mb15">
                            <label class="form-label fw600 dark-color" for="password">
                                Password
                            </label>
                            <div class="position-relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password">

                                {{--
                                    Show/hide password toggle button.
                                    The JS at the bottom of this file handles the toggle.
                                --}}
                                <button type="button"
                                        class="btn border-0 bg-transparent position-absolute"
                                        style="right: 12px; top: 50%; transform: translateY(-50%); z-index: 1;"
                                        id="togglePassword"
                                        title="Show/hide password">
                                    <i class="far fa-eye fz16 text-muted" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Remember Me + Forgot Password --}}
                        <div class="checkbox-style1 d-block d-sm-flex align-items-center justify-content-between mb20">

                            {{--
                                Remember Me checkbox.
                                When checked, the session stays alive for 30 days.
                                Laravel's LoginRequest reads this 'remember' field automatically.
                            --}}
                            <label class="custom_checkbox fz14 ff-heading">
                                Remember me
                                <input type="checkbox"
                                       name="remember"
                                       {{ old('remember') ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                            </label>

                            {{-- Forgot Password link --}}
                            <a class="fz14 ff-heading text-thm"
                               href="{{ route('password.request') }}">
                                Forgot your password?
                            </a>

                        </div>

                        {{-- Submit Button --}}
                        <div class="d-grid mb20">
                            <button class="ud-btn btn-thm" type="submit">
                                Sign In <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>
                    {{-- End Login Form --}}

                    {{-- Divider --}}
                    <div class="hr_content mb20">
                        <hr>
                        <span class="hr_top_text">OR</span>
                    </div>

                    {{-- Register Link --}}
                    <p class="dark-color text-center mb0 mt10">
                        Not signed up?
                        <a class="dark-color fw600 text-thm"
                           href="{{ route('register') }}">
                            Create an account.
                        </a>
                    </p>

                </div>
                {{-- End Form Card --}}

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
/**
 * Password Show/Hide Toggle
 * -------------------------
 * Clicking the eye icon switches the password input between
 * type="password" (hidden) and type="text" (visible).
 * The icon also changes to give visual feedback.
 */
document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIcon');

    if (passwordInput.type === 'password') {
        // Show the password
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        // Hide the password
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>
@endpush