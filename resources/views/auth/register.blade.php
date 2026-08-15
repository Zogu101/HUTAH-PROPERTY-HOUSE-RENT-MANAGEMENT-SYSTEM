{{--
|--------------------------------------------------------------------------
| Register View
|--------------------------------------------------------------------------
| Uses your page-register.html template styling.
| This is a significantly expanded version of the original template form —
| we add all fields required by your project scope.
|
| WHAT THIS HANDLES:
|   - Full name, email, phone
|   - Role selection (Landlord / Tenant) — visually styled as cards
|   - Password with live strength indicator
|   - Password confirmation
|   - Optional referral code
|   - Inline validation errors on every field
|   - old() values so fields are repopulated on validation failure
|   - After submit → redirects to email verification notice
|
| CHANGES FROM ORIGINAL:
|   1. Role section now respects $lockRole (passed from controller).
|      When $lockRole is true (guest came via ?context=apply from a
|      property page), the Landlord card is hidden, the Tenant card
|      is shown as the only option with a lock notice, and the hidden
|      input is forced to 'tenant' — the user cannot change it.
|   2. Removed the duplicate referral code field that appeared twice.
--}}
@extends('layouts.app')

@section('title', 'Create Account — Hutah')
@section('meta_description', 'Create your free Hutah account to browse properties, apply for rentals, or list your property.')

@section('content')

<section class="our-compare pt60 pb60">

    {{-- Decorative background icon --}}
    <img src="{{ asset('assets/images/icon/register-page-icon.svg') }}"
         alt=""
         class="login-bg-icon wow fadeInLeft"
         data-wow-delay="300ms">

    <div class="container">
        <div class="row wow fadeInRight" data-wow-delay="300ms">

            <div class="col-lg-7">

                <div class="log-reg-form signup-modal form-style1 bgc-white p50 p30-sm default-box-shadow2 bdrs12">

                    {{-- Header --}}
                    <div class="text-center mb40">
                        <a href="{{ route('home') }}">
                            <img class="mb25"
                                 src="{{ asset('assets/images/header-logo2.svg') }}"
                                 alt="Hutah">
                        </a>
                        <h2>Create Account</h2>
                        <p class="text">
                            Join Hutah — Nigeria's complete rental management platform.
                        </p>
                    </div>

                    {{-- Global validation errors summary --}}
                    @if($errors->any())
                        <div class="alert alert-danger bdrs8 mb25">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        {{--
                        |------------------------------------------------------
                        | ROLE SELECTION
                        |------------------------------------------------------
                        | CHANGE: We now check $lockRole (set by the controller
                        | when the guest arrives via ?context=apply from a
                        | property page).
                        |
                        | When $lockRole is TRUE:
                        |   - The Landlord card is hidden entirely
                        |   - The Tenant card is shown with a lock icon
                        |   - A notice explains why only Tenant is available
                        |   - The hidden input is forced to 'tenant'
                        |   - selectRole() JS is not needed — role is fixed
                        |
                        | When $lockRole is FALSE (normal registration):
                        |   - Both cards shown as before — no change
                        --}}
                        <div class="mb30">
                            <label class="form-label fw600 dark-color mb15">
                                I am registering as <span class="text-danger">*</span>
                            </label>

                            @if($lockRole)
                                {{--
                                | LOCKED STATE — coming from a property apply flow.
                                | Only show Tenant card, explain why.
                                --}}
                                <div class="alert bdrs8 mb15 p15"
                                     style="background:#fff3e0; border:1px solid #ffcc80;">
                                    <p class="fz13 mb-0">
                                        <i class="ri-lock-2-line me-1 text-warning"></i>
                                        <strong>You're applying for a property.</strong>
                                        Only Tenant accounts can apply for properties.
                                        <a href="{{ route('register') }}" class="text-thm fw600 ms-1">
                                            Register as a Landlord instead?
                                        </a>
                                    </p>
                                </div>

                                {{-- Single locked Tenant card --}}
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="role-card bdrs12 p20 text-center border-thm bgc-thm-light bdrs12"
                                             style="cursor: default;">
                                            <span class="flaticon-user fz30 d-block mb10 text-thm"></span>
                                            <h6 class="mb-1 text-thm">Tenant</h6>
                                            <p class="fz13 text-muted mb-0">
                                                I want to find and rent a property
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Force role to tenant — not changeable by JS --}}
                                <input type="hidden" name="role" id="role_input" value="tenant">

                            @else
                                {{--
                                | NORMAL STATE — both role cards shown.
                                | Identical to your original code.
                                --}}
                                <div class="row g-3">

                                    {{-- Landlord Card --}}
                                    <div class="col-6">
                                        <div class="role-card bdrs12 p20 text-center border cursor-pointer
                                                    {{ old('role') === 'landlord' ? 'border-thm bgc-thm-light' : 'border' }}"
                                             id="role-landlord"
                                             onclick="selectRole('landlord')"
                                             style="cursor: pointer; transition: all 0.2s;">
                                            <span class="flaticon-home fz30 d-block mb10
                                                         {{ old('role') === 'landlord' ? 'text-thm' : 'text-muted' }}"
                                                  id="icon-landlord"></span>
                                            <h6 class="mb-1 {{ old('role') === 'landlord' ? 'text-thm' : '' }}"
                                                id="label-landlord">
                                                Landlord
                                            </h6>
                                            <p class="fz13 text-muted mb-0">
                                                I want to list and manage properties
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Tenant Card --}}
                                    <div class="col-6">
                                        <div class="role-card bdrs12 p20 text-center border cursor-pointer
                                                    {{ old('role') === 'tenant' || !old('role') ? 'border-thm bgc-thm-light' : 'border' }}"
                                             id="role-tenant"
                                             onclick="selectRole('tenant')"
                                             style="cursor: pointer; transition: all 0.2s;">
                                            <span class="flaticon-user fz30 d-block mb10
                                                         {{ old('role') === 'tenant' || !old('role') ? 'text-thm' : 'text-muted' }}"
                                                  id="icon-tenant"></span>
                                            <h6 class="mb-1 {{ old('role') === 'tenant' || !old('role') ? 'text-thm' : '' }}"
                                                id="label-tenant">
                                                Tenant
                                            </h6>
                                            <p class="fz13 text-muted mb-0">
                                                I want to find and rent a property
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                <input type="hidden"
                                       name="role"
                                       id="role_input"
                                       value="{{ old('role', 'tenant') }}">

                            @endif

                            @error('role')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- FULL NAME --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="name">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                placeholder="Enter your full name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name">
                            @error('name')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- EMAIL ADDRESS --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="email">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                placeholder="Enter your email address"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username">
                            @error('email')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- PHONE NUMBER --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="phone">
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                placeholder="e.g. 08012345678"
                                value="{{ old('phone') }}"
                                required
                                autocomplete="tel">
                            @error('phone')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="password">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                    placeholder="Create a strong password"
                                    required
                                    autocomplete="new-password"
                                    oninput="checkPasswordStrength(this.value)">
                                <button type="button"
                                        class="btn border-0 bg-transparent position-absolute"
                                        style="right: 12px; top: 50%; transform: translateY(-50%); z-index: 1;"
                                        onclick="togglePasswordVisibility('password', 'pwIcon')">
                                    <i class="far fa-eye fz16 text-muted" id="pwIcon"></i>
                                </button>
                            </div>

                            <div id="password-strength-bar" class="mt-2" style="display: none;">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div style="flex: 1; height: 4px; background: #eee; border-radius: 2px;">
                                        <div id="strength-fill"
                                             style="height: 100%; width: 0%; border-radius: 2px; transition: all 0.3s;">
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
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- CONFIRM PASSWORD --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="password_confirmation">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Re-enter your password"
                                    required
                                    autocomplete="new-password"
                                    oninput="checkPasswordMatch()">
                                <button type="button"
                                        class="btn border-0 bg-transparent position-absolute"
                                        style="right: 12px; top: 50%; transform: translateY(-50%); z-index: 1;"
                                        onclick="togglePasswordVisibility('password_confirmation', 'pwConfirmIcon')">
                                    <i class="far fa-eye fz16 text-muted" id="pwConfirmIcon"></i>
                                </button>
                            </div>
                            <p id="password-match-msg" class="fz12 mt-1 mb-0" style="display:none;"></p>
                        </div>

                        {{--
                        | REFERRAL CODE (Optional)
                        |
                        | CHANGE FROM ORIGINAL:
                        |   This field appeared TWICE in the original view — once fully
                        |   styled and once as a plain raw duplicate below it.
                        |   The duplicate has been removed. Only this one remains.
                        --}}
                        <div class="mb25">
                            <label class="form-label fw600 dark-color" for="referral_code">
                                Referral Code
                                <span class="fz13 fw400 text-muted">(optional)</span>
                            </label>
                            <input
                                type="text"
                                id="referral_code"
                                name="referral_code"
                                class="form-control {{ $errors->has('referral_code') ? 'is-invalid' : '' }}"
                                placeholder="e.g. HUTAH-K9X2MN"
                                value="{{ old('referral_code', request('ref')) }}"
                                autocomplete="off"
                                style="text-transform: uppercase;"
                                oninput="this.value = this.value.toUpperCase()">
                            @error('referral_code')
                                <p class="text-danger fz13 mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Terms notice --}}
                        <p class="fz13 text-muted mb25">
                            By creating an account, you agree to our
                            <a href="#" class="text-thm">Terms of Use</a> and
                            <a href="#" class="text-thm">Privacy Policy</a>.
                        </p>

                        {{-- Submit Button --}}
                        <div class="d-grid mb20">
                            <button class="ud-btn btn-thm" type="submit" id="submitBtn">
                                Create Account <i class="fal fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </form>

                    <div class="hr_content mb20">
                        <hr>
                        <span class="hr_top_text">OR</span>
                    </div>

                    <p class="dark-color text-center mb0 mt10">
                        Already have an account?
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
 * ROLE CARD SELECTION
 * Only runs when $lockRole is false (both cards visible).
 * When $lockRole is true, the role is already fixed to 'tenant'
 * via the hidden input and this function is never called.
 */
function selectRole(role) {
    ['landlord', 'tenant'].forEach(function(r) {
        const card  = document.getElementById('role-' + r);
        const icon  = document.getElementById('icon-' + r);
        const label = document.getElementById('label-' + r);

        if (!card) return; // Guard: landlord card won't exist when lockRole=true
        card.classList.remove('border-thm', 'bgc-thm-light');
        card.classList.add('border');
        icon.classList.remove('text-thm');
        icon.classList.add('text-muted');
        label.classList.remove('text-thm');
    });

    const selectedCard  = document.getElementById('role-' + role);
    const selectedIcon  = document.getElementById('icon-' + role);
    const selectedLabel = document.getElementById('label-' + role);

    if (!selectedCard) return; // Guard: card may not exist in locked state
    selectedCard.classList.remove('border');
    selectedCard.classList.add('border-thm', 'bgc-thm-light');
    selectedIcon.classList.remove('text-muted');
    selectedIcon.classList.add('text-thm');
    selectedLabel.classList.add('text-thm');

    document.getElementById('role_input').value = role;
}

/**
 * PASSWORD SHOW / HIDE TOGGLE
 */
function togglePasswordVisibility(inputId, iconId) {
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

/**
 * PASSWORD STRENGTH INDICATOR
 */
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
        1: { label: 'Weak',        color: '#dc3545', width: '25%'  },
        2: { label: 'Fair',        color: '#fd7e14', width: '50%'  },
        3: { label: 'Strong',      color: '#0d6efd', width: '75%'  },
        4: { label: 'Very Strong', color: '#198754', width: '100%' },
    };

    const level = levels[score] || levels[1];
    fill.style.width           = level.width;
    fill.style.backgroundColor = level.color;
    label.textContent          = level.label;
    label.style.color          = level.color;
}

/**
 * PASSWORD MATCH CHECKER
 */
function checkPasswordMatch() {
    const password     = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    const msg          = document.getElementById('password-match-msg');

    if (confirmation.length === 0) { msg.style.display = 'none'; return; }

    msg.style.display = 'block';
    if (password === confirmation) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = '#198754';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = '#dc3545';
    }
}

/**
 * FORM SUBMIT PROTECTION — prevents double submission
 */
document.getElementById('registerForm').addEventListener('submit', function() {
    const btn       = document.getElementById('submitBtn');
    btn.disabled    = true;
    btn.innerHTML   = '<span class="spinner-border spinner-border-sm me-2"></span>Creating account...';
});

/**
 * Set the correct default role card on page load.
 * Skipped automatically when lockRole=true because the
 * landlord card element won't exist in the DOM.
 */
document.addEventListener('DOMContentLoaded', function() {
    const roleInput = document.getElementById('role_input');
    if (roleInput) {
        const currentRole = roleInput.value || 'tenant';
        selectRole(currentRole);
    }
});
</script>
@endpush