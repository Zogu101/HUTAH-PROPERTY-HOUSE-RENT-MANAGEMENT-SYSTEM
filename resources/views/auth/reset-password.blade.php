{{--
|--------------------------------------------------------------------------
| Reset Password Page
|--------------------------------------------------------------------------
| The user arrives here by clicking the link in their reset email.
| The link contains a signed token that Laravel validates automatically.
|
| FLOW:
|   1. User clicks reset link in email
|   2. Laravel validates the token (expired = redirect to forgot-password)
|   3. User sees this form — enters new password + confirmation
|   4. On success → redirected to login with success message
|   5. A "password was changed" notification email is sent automatically
--}}
@extends('layouts.app')

@section('title', 'Reset Password — Hutah')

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
                        <h2>Set New Password</h2>
                        <p class="text">
                            Create a strong new password for your account.
                        </p>
                    </div>

                    {{-- Errors --}}
                    @if($errors->any())
                        <div class="alert alert-danger bdrs8 mb25">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.store') }}" id="resetForm">
                        @csrf

                        {{--
                        | token and email are hidden fields.
                        | The token comes from the URL and is required by Laravel
                        | to validate that this reset request is legitimate.
                        | NEVER remove these — the reset will fail without them.
                        --}}
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="email">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                placeholder="Your email address"
                                value="{{ old('email', $request->email) }}"
                                required
                                autocomplete="username">
                            @error('email')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- New Password --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="password">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                    placeholder="Enter new password"
                                    required
                                    autocomplete="new-password"
                                    oninput="checkPasswordStrength(this.value)">
                                <button type="button"
                                        class="btn border-0 bg-transparent position-absolute"
                                        style="right:12px;top:50%;transform:translateY(-50%);z-index:10;"
                                        onclick="togglePw('password','pwIcon1')">
                                    <i class="far fa-eye fz16 text-muted" id="pwIcon1"></i>
                                </button>
                            </div>

                            {{-- Strength bar --}}
                            <div id="password-strength-bar" class="mt-2" style="display:none;">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div style="flex:1;height:4px;background:#eee;border-radius:2px;">
                                        <div id="strength-fill"
                                             style="height:100%;width:0%;border-radius:2px;transition:all 0.3s;">
                                        </div>
                                    </div>
                                    <span id="strength-label" class="fz12 fw600"></span>
                                </div>
                                <p class="fz12 text-muted mb-0">
                                    Use 8+ characters with uppercase, lowercase, numbers and symbols.
                                </p>
                            </div>

                            @error('password')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Confirm New Password --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color"
                                   for="password_confirmation">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Re-enter new password"
                                    required
                                    autocomplete="new-password"
                                    oninput="checkMatch()">
                                <button type="button"
                                        class="btn border-0 bg-transparent position-absolute"
                                        style="right:12px;top:50%;transform:translateY(-50%);z-index:10;"
                                        onclick="togglePw('password_confirmation','pwIcon2')">
                                    <i class="far fa-eye fz16 text-muted" id="pwIcon2"></i>
                                </button>
                            </div>
                            <p id="match-msg" class="fz12 mt-1 mb-0" style="display:none;"></p>
                        </div>

                        <div class="d-grid mb20">
                            <button type="submit" class="ud-btn btn-thm" id="submitBtn">
                                Reset Password
                                <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function checkPasswordStrength(password) {
    const bar   = document.getElementById('password-strength-bar');
    const fill  = document.getElementById('strength-fill');
    const label = document.getElementById('strength-label');
    if (password.length === 0) { bar.style.display = 'none'; return; }
    bar.style.display = 'block';
    let score = 0;
    if (password.length >= 8)          score++;
    if (/[A-Z]/.test(password))        score++;
    if (/[0-9]/.test(password))        score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    const levels = {
        1: { label: 'Weak',        color: '#dc3545', width: '25%' },
        2: { label: 'Fair',        color: '#fd7e14', width: '50%' },
        3: { label: 'Strong',      color: '#0d6efd', width: '75%' },
        4: { label: 'Very Strong', color: '#198754', width: '100%' },
    };
    const level = levels[score] || levels[1];
    fill.style.width           = level.width;
    fill.style.backgroundColor = level.color;
    label.textContent          = level.label;
    label.style.color          = level.color;
}

function checkMatch() {
    const pw   = document.getElementById('password').value;
    const conf = document.getElementById('password_confirmation').value;
    const msg  = document.getElementById('match-msg');
    if (conf.length === 0) { msg.style.display = 'none'; return; }
    msg.style.display = 'block';
    if (pw === conf) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = '#198754';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = '#dc3545';
    }
}

document.getElementById('resetForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Resetting...';
});
</script>
@endpush