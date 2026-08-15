{{--
|--------------------------------------------------------------------------
| Forgot Password — Step 3 & 4: Enter OTP
|--------------------------------------------------------------------------
| Shown after the user submits their email in Step 1.
| The user enters the 6-digit code sent to their email.
| Guarded by session('password_reset_email') in the controller.
--}}
@extends('layouts.app')

@section('title', 'Enter Reset Code — Hutah')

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
                        <div class="mb15" style="font-size:50px;">📨</div>
                        <h2>Check Your Email</h2>
                        <p class="text">
                            We sent a 6-digit reset code to<br>
                            <strong>{{ session('password_reset_email') }}</strong>.<br>
                            Enter it below to continue.
                        </p>
                    </div>

                    {{-- Success flash (e.g. after resend) --}}
                    @if(session('success'))
                        <div class="alert alert-success bdrs8 mb25 text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- OTP errors --}}
                    @if($errors->has('otp'))
                        <div class="alert alert-danger bdrs8 mb25 text-center">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first('otp') }}
                        </div>
                    @endif

                    {{--
                        STEP 4 FORM
                        action → POST /forgot-password/otp
                        Handled by PasswordResetOtpController@verifyOtp
                    --}}
                    <form method="POST"
                          action="{{ route('password.otp.verify') }}"
                          id="otpForm">
                        @csrf

                        {{--
                            6-digit OTP input boxes.
                            Each box accepts one digit.
                            JS auto-advances focus to the next box.
                            The real hidden input collects the full 6-digit value.
                        --}}
                        <div class="mb30">
                            <label class="form-label fw600 dark-color text-center d-block mb20">
                                Verification Code
                            </label>

                            {{-- 6 visible single-digit boxes --}}
                            <div class="d-flex justify-content-center gap-2 mb15"
                                 id="otpBoxes">
                                @for($i = 0; $i < 6; $i++)
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="1"
                                        class="otp-box form-control text-center fw700 fz20"
                                        style="width:52px;height:56px;border-radius:10px;
                                               border:2px solid #e0e0e0;font-size:24px;"
                                        autocomplete="off">
                                @endfor
                            </div>

                            {{-- Hidden input that holds the combined OTP value --}}
                            <input type="hidden" name="otp" id="otpHidden">
                        </div>

                        <div class="d-grid mb20">
                            <button type="submit"
                                    class="ud-btn btn-thm"
                                    id="submitBtn"
                                    disabled>
                                Verify Code
                                <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>

                    {{-- Resend OTP section with countdown timer --}}
                    <div class="text-center mt10">
                        <p class="fz14 dark-color mb10">
                            Didn't receive the code?
                        </p>

                        {{-- Countdown timer — hidden after it hits 0 --}}
                        <p id="countdown-text" class="fz13 text-muted mb10">
                            Resend available in <strong id="timer">60</strong>s
                        </p>

                        {{-- Resend form — hidden until countdown finishes --}}
                        <form method="POST"
                              action="{{ route('password.otp.resend') }}"
                              id="resendForm"
                              style="display:none;">
                            @csrf
                            <button type="submit"
                                    class="btn btn-link text-thm fw600 p0 fz14">
                                <i class="fas fa-redo me-1"></i>
                                Resend Code
                            </button>
                        </form>
                    </div>

                    <hr class="mt25 mb20">

                    <p class="dark-color text-center mb0 fz13">
                        Wrong email?
                        <a class="dark-color fw600 text-thm"
                           href="{{ route('password.request') }}">
                            Go back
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
 * OTP Box Logic
 * -------------
 * Handles the 6 individual digit boxes:
 *   - Auto-advances to next box when a digit is typed
 *   - Auto-moves back when backspace is pressed
 *   - Combines all 6 digits into the hidden input
 *   - Enables/disables the submit button based on completion
 *   - Handles paste (user pastes the full 6-digit code)
 */
const boxes      = document.querySelectorAll('.otp-box');
const hiddenOtp  = document.getElementById('otpHidden');
const submitBtn  = document.getElementById('submitBtn');

/**
 * Combine all box values into the hidden input.
 * Enable submit only when all 6 boxes are filled.
 */
function syncOtp() {
    const val = Array.from(boxes).map(b => b.value).join('');
    hiddenOtp.value  = val;
    submitBtn.disabled = val.length < 6;

    // Highlight boxes — green when filled, default when empty
    boxes.forEach(b => {
        b.style.borderColor = b.value ? '#198754' : '#e0e0e0';
    });
}

boxes.forEach((box, index) => {

    // Only allow numeric input
    box.addEventListener('input', function () {
        // Strip non-numeric characters
        this.value = this.value.replace(/[^0-9]/g, '');

        if (this.value.length === 1 && index < 5) {
            // Move focus to next box
            boxes[index + 1].focus();
        }
        syncOtp();
    });

    // Backspace handling — move to previous box
    box.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !this.value && index > 0) {
            boxes[index - 1].focus();
            boxes[index - 1].value = '';
            syncOtp();
        }
    });

    // Handle paste — spread digits across boxes
    box.addEventListener('paste', function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData)
            .getData('text')
            .replace(/[^0-9]/g, '')
            .slice(0, 6);

        pasted.split('').forEach((char, i) => {
            if (boxes[i]) boxes[i].value = char;
        });

        // Focus last filled box
        const lastIndex = Math.min(pasted.length, 5);
        boxes[lastIndex].focus();
        syncOtp();
    });

    // Select all text when box is clicked (easier to retype)
    box.addEventListener('focus', function () {
        this.select();
    });
});

/**
 * Disable submit button + show spinner after form submission.
 * Prevents double-clicking.
 */
document.getElementById('otpForm').addEventListener('submit', function () {
    submitBtn.disabled  = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
});

/**
 * Countdown Timer — 60 seconds before resend is available.
 * After countdown, hides the timer text and shows the resend button.
 */
(function startCountdown() {
    let seconds       = 60;
    const timerEl     = document.getElementById('timer');
    const countdownP  = document.getElementById('countdown-text');
    const resendForm  = document.getElementById('resendForm');

    const interval = setInterval(function () {
        seconds--;
        timerEl.textContent = seconds;

        if (seconds <= 0) {
            clearInterval(interval);
            countdownP.style.display = 'none';
            resendForm.style.display = 'block';
        }
    }, 1000);
})();
</script>
@endpush