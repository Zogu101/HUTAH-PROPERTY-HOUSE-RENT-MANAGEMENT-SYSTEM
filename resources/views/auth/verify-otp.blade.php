@extends('layouts.app')

@section('title', 'Enter Verification Code — Hutah')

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
                        <div class="mb15" style="font-size: 50px;">📬</div>
                        <h2>Enter Verification Code</h2>
                        <p class="text">
                            We sent a 6-digit code to
                            <strong>{{ Auth::user()->email }}</strong>.
                            Enter it below to verify your account.
                        </p>
                    </div>

                    {{-- Success message --}}
                    @if(session('success'))
                        <div class="alert alert-success bdrs8 mb25 text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error message (from session — e.g. mail failed on register) --}}
                    @if(session('error'))
                        <div class="alert alert-danger bdrs8 mb25 text-center">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- OTP validation error --}}
                    @if($errors->has('otp'))
                        <div class="alert alert-danger bdrs8 mb25 text-center">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first('otp') }}
                        </div>
                    @endif

                    {{-- OTP Form --}}
                    <form method="POST"
                          action="{{ route('verification.otp.verify') }}"
                          id="otpForm">
                        @csrf

                        <div class="mb30">
                            <label class="form-label fw600 dark-color text-center d-block mb20">
                                Verification Code
                            </label>

                            <div class="d-flex justify-content-center gap-2 mb-3"
                                 id="otp-inputs">
                                @for($i = 1; $i <= 6; $i++)
                                    <input
                                        type="text"
                                        class="otp-digit form-control text-center fw700"
                                        maxlength="1"
                                        pattern="[0-9]"
                                        inputmode="numeric"
                                        autocomplete="off"
                                        style="width: 52px; height: 56px; font-size: 22px; border-radius: 8px; border: 2px solid #ddd;">
                                @endfor
                            </div>

                            {{-- Hidden field that holds the combined 6-digit OTP --}}
                            <input type="hidden" name="otp" id="otp-combined">
                        </div>

                        <div class="d-grid mb20">
                            <button type="submit"
                                    class="ud-btn btn-thm"
                                    id="verifyBtn">
                                Verify Email
                                <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>

                    {{-- Timer and Resend --}}
                    <div class="text-center mb20">
                        <p class="fz14 text-muted mb-1">
                            Code expires in
                            <span id="countdown" class="fw600 text-thm">60:00</span>
                        </p>
                    </div>

                    <div class="hr_content mb20">
                        <hr>
                        <span class="hr_top_text">Did not receive it?</span>
                    </div>

                    {{-- Resend Form --}}
                    <form method="POST" action="{{ route('verification.otp.resend') }}">
                        @csrf
                        <div class="d-grid mb20">
                            <button type="submit" class="ud-btn btn-white fw400">
                                <i class="fas fa-redo me-2"></i>
                                Resend Code
                            </button>
                        </div>
                    </form>

                    {{-- Wrong email? Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <p class="text-center fz13 text-muted mb-0">
                            Wrong email?
                            <button type="submit"
                                    class="btn border-0 bg-transparent text-thm fw600 p-0 fz13">
                                Log out and try again
                            </button>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
const inputs    = document.querySelectorAll('.otp-digit');
const combined  = document.getElementById('otp-combined');
const form      = document.getElementById('otpForm');
const verifyBtn = document.getElementById('verifyBtn');

// Combine all 6 digits into the hidden input.
// CHANGE: This is now called on every input event AND at the top of the
// submit handler — guaranteeing the hidden field is always up to date
// before validation or submission runs.
function updateCombined() {
    combined.value = Array.from(inputs).map(function(i) {
        return i.value;
    }).join('');
}

// Auto-advance on input
inputs.forEach(function(input, index) {

    input.addEventListener('input', function() {
        // Keep only digits
        this.value = this.value.replace(/[^0-9]/g, '').slice(-1);

        // Move to next input if this one is filled
        if (this.value && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }

        updateCombined();
    });

    // Backspace moves to previous input
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && index > 0) {
            inputs[index - 1].focus();
        }
    });

    // Style active input
    input.addEventListener('focus', function() {
        this.style.borderColor = '#1c2b54';
        this.style.outline     = 'none';
        this.style.boxShadow   = '0 0 0 3px rgba(28, 43, 84, 0.15)';
    });

    input.addEventListener('blur', function() {
        this.style.borderColor = this.value ? '#1c2b54' : '#ddd';
        this.style.boxShadow   = 'none';
    });

});

// Handle paste — fill all 6 boxes from a pasted code
inputs[0].addEventListener('paste', function(e) {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData)
        .getData('text')
        .replace(/[^0-9]/g, '')
        .slice(0, 6);

    pasted.split('').forEach(function(char, i) {
        if (inputs[i]) inputs[i].value = char;
    });

    const nextEmpty = Array.from(inputs).findIndex(function(inp) {
        return !inp.value;
    });
    (inputs[nextEmpty] || inputs[5]).focus();

    updateCombined();
});

// Submit handler
form.addEventListener('submit', function(e) {
    /*
    | CHANGE: Call updateCombined() HERE FIRST before reading combined.value.
    |
    | In the original, the hidden input was only updated inside the individual
    | input event listeners. If the user typed the last digit without triggering
    | an input event (e.g. autofill, certain mobile keyboards), the hidden field
    | would still be empty or incomplete when submit fired — causing Laravel's
    | validation to reject it silently and redirect back to this page.
    |
    | By calling updateCombined() at the very start of the submit handler,
    | we guarantee the hidden field reflects exactly what is in the boxes
    | at the moment the user clicks Verify.
    */
    updateCombined();

    const code = combined.value;

    if (code.length !== 6) {
        e.preventDefault();
        inputs.forEach(function(input) {
            if (!input.value) {
                input.style.borderColor = '#dc3545';
            }
        });
        return;
    }

    verifyBtn.disabled  = true;
    verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
});

/**
 * COUNTDOWN TIMER — 60 minutes
 */
let timeLeft = 60 * 60;

function updateCountdown() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    document.getElementById('countdown').textContent =
        String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

    if (timeLeft > 0) {
        timeLeft--;
        setTimeout(updateCountdown, 1000);
    } else {
        const el = document.getElementById('countdown');
        el.textContent  = 'Expired';
        el.style.color  = '#dc3545';
    }
}

updateCountdown();

// Focus first input on page load
inputs[0].focus();
</script>
@endpush