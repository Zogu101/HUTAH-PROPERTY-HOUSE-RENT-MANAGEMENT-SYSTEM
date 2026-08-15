{{--
|--------------------------------------------------------------------------
| Forgot Password — Step 1: Enter Email
|--------------------------------------------------------------------------
| The user enters their email address here.
| Whether the email exists or not, they always see the same
| response after submitting (prevents email enumeration attacks).
--}}
@extends('layouts.app')

@section('title', 'Forgot Password — Hutah')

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
                        <div class="mb15" style="font-size: 50px;">🔐</div>
                        <h2>Forgot Password?</h2>
                        <p class="text">
                            Enter your registered email address and we will
                            send you a 6-digit reset code.
                        </p>
                    </div>

                    {{-- Success message after submitting the form --}}
                    @if(session('success'))
                        <div class="alert alert-success bdrs8 mb25 text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger bdrs8 mb25">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{--
                        STEP 1 FORM
                        action → POST /forgot-password
                        Handled by PasswordResetOtpController@sendOtp
                    --}}
                    <form method="POST" action="{{ route('password.email') }}" id="forgotForm">
                        @csrf

                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="email">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                {{-- old('email') repopulates if validation fails --}}
                                value="{{ old('email') }}"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                placeholder="Enter your registered email"
                                required
                                autofocus
                                autocomplete="username">

                            @error('email')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="d-grid mb20">
                            <button type="submit"
                                    class="ud-btn btn-thm"
                                    id="submitBtn">
                                Send Reset Code
                                <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>

                    <div class="hr_content mb20">
                        <hr>
                        <span class="hr_top_text">OR</span>
                    </div>

                    <p class="dark-color text-center mb0">
                        Remember your password?
                        <a class="dark-color fw600 text-thm" href="{{ route('login') }}">
                            Sign in.
                        </a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
/**
 * Disable submit button after click to prevent double submission.
 * Shows a spinner to give the user visual feedback.
 */
document.getElementById('forgotForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
});
</script>
@endpush