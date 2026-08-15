{{--
|--------------------------------------------------------------------------
| Profile Page — All Roles
|--------------------------------------------------------------------------
| File: resources/views/profile/show.blade.php
|
| Adapts to tenant (Homez layout), landlord and admin (Lahomes layout).
| Landlords get an extra "Bank / Payout Details" section.
--}}
@php
    $isLandlord = auth()->user()->isLandlord();
    $isTenant   = auth()->user()->isTenant();
    $isAdmin    = auth()->user()->isAdmin();
    $layout     = $isLandlord ? 'layouts.landlord'
                : ($isAdmin  ? 'layouts.admin'
                              : 'layouts.tenant');

    // Route prefix based on role — all profile routes are now role-scoped
    // e.g. landlord.profile.photo, tenant.profile.photo, admin.profile.photo
    $routePrefix = $isLandlord ? 'landlord' : ($isAdmin ? 'admin' : 'tenant');
@endphp

@extends($layout)

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection

@section('content')

{{-- Flash messages --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- ================================================================
         LEFT — Avatar + Photo Upload
    ================================================================ --}}
    <div class="col-xl-4">
        <div class="{{ $isTenant ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30' : 'card mb-4' }}">
            @unless($isTenant)
                <div class="card-header">
                    <h4 class="card-title mb-0">Profile Photo</h4>
                </div>
                <div class="card-body">
            @endunless

            {{-- Avatar --}}
            <div class="text-center mb-4">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle"
                         style="width:100px;height:100px;object-fit:cover;
                                border:3px solid {{ $isLandlord ? '#4361ee' : '#198754' }};">
                @else
                    <div class="rounded-circle d-flex align-items-center
                                justify-content-center text-white fw-bold mx-auto"
                         style="width:100px;height:100px;font-size:36px;
                                background:{{ $isLandlord ? '#4361ee' : ($isAdmin ? '#7b2d8b' : '#198754') }};">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <p class="fw-semibold mt-2 mb-1">{{ $user->name }}</p>
                <span class="badge px-3 py-1
                    {{ $isLandlord ? 'bg-primary-subtle text-primary' :
                       ($isAdmin   ? 'bg-purple-subtle text-purple' :
                                     'bg-success-subtle text-success') }}">
                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
            </div>

            {{-- Photo Upload Form --}}
            <form method="POST"
                  action="{{ route($routePrefix . '.profile.photo') }}"
                  enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <input type="file"
                           name="photo"
                           class="form-control"
                           accept="image/jpeg,image/png,image/jpg,image/webp">
                    <p class="text-muted small mt-1 mb-0">
                        Max 2MB. JPG, PNG, or WEBP.
                    </p>
                </div>
                <button type="submit"
                        class="{{ $isTenant ? 'ud-btn btn-white2 w-100' : 'btn btn-outline-primary w-100' }}">
                    @if($isTenant)
                        Upload Photo <i class="fal fa-upload ml5"></i>
                    @else
                        <i class="ri-upload-2-line me-2"></i> Upload Photo
                    @endif
                </button>
            </form>

            @unless($isTenant)</div>@endunless
        </div>

        {{-- Tenant screening score --}}
        @if($isTenant)
            @php $score = $user->getScreeningScore() ?? 0; @endphp
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
                <h5 class="title fz16 mb20">Tenant Score</h5>
                <div class="text-center mb-3">
                    <div class="fz32 fw600"
                         style="color:{{ $score >= 80 ? '#27ae60' : ($score >= 50 ? '#f39c12' : '#e74c3c') }};">
                        {{ $score }}%
                    </div>
                </div>
                <div class="progress mb-3" style="height:8px;">
                    <div class="progress-bar {{ $score >= 80 ? 'bg-success' : ($score >= 50 ? 'bg-warning' : 'bg-danger') }}"
                         style="width:{{ $score }}%"></div>
                </div>
                <p class="text fz12 mb-0">
                    Complete your profile to improve your screening score and get approved faster.
                </p>
            </div>
        @endif
    </div>

    {{-- ================================================================
         RIGHT — Profile Info + Password + Bank Details
    ================================================================ --}}
    <div class="col-xl-8">

        {{-- Personal Information --}}
        <div class="{{ $isTenant ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30' : 'card mb-4' }}">
            @unless($isTenant)
                <div class="card-header">
                    <h4 class="card-title mb-0">Personal Information</h4>
                </div>
                <div class="card-body">
            @else
                <h5 class="title fz17 mb25">Personal Information</h5>
            @endunless

            @if($errors->hasBag('default') || $errors->any())
                <div class="alert alert-danger mb-3">
                    @foreach($errors->all() as $error)
                        <p class="mb-0 small">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route($routePrefix . '.profile.update') }}">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            Full Name *
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            Email Address
                        </label>
                        <input type="email" value="{{ $user->email }}"
                               class="form-control bg-light" disabled>
                        <p class="text-muted small mt-1 mb-0">Email cannot be changed</p>
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            Phone Number
                        </label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               class="form-control"
                               placeholder="e.g. 08012345678">
                    </div>

                    @if($isTenant)
                        <div class="col-md-6">
                            <label class="form-label fw600 dark-color">Date of Birth</label>
                            <input type="date" name="date_of_birth"
                                   value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                                   class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw600 dark-color">National ID / NIN</label>
                            <input type="text" name="national_id"
                                   value="{{ old('national_id', $user->national_id) }}"
                                   class="form-control" placeholder="e.g. 12345678901">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw600 dark-color">Income Range</label>
                            <select name="income_range" class="form-select">
                                <option value="">— Select —</option>
                                @foreach(['Below ₦50,000','₦50,000 – ₦100,000','₦100,000 – ₦300,000','₦300,000 – ₦500,000','Above ₦500,000'] as $range)
                                    <option value="{{ $range }}"
                                            {{ old('income_range', $user->income_range) === $range ? 'selected' : '' }}>
                                        {{ $range }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw600 dark-color">Current Address</label>
                            <textarea name="current_address" class="form-control" rows="2"
                                      placeholder="Your current residential address">{{ old('current_address', $user->current_address) }}</textarea>
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <button type="submit"
                            class="{{ $isTenant ? 'ud-btn btn-thm' : 'btn btn-primary' }}">
                        @if($isTenant)
                            Save Changes <i class="fal fa-arrow-right-long"></i>
                        @else
                            <i class="ri-save-line me-2"></i> Save Changes
                        @endif
                    </button>
                </div>
            </form>

            @unless($isTenant)</div>@endunless
        </div>

        {{-- ================================================================
             BANK / PAYOUT DETAILS (Landlord only)
        ================================================================ --}}
        @if($isLandlord)
            <div class="card mb-4" style="border-left: 4px solid #198754 !important;">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="card-title mb-0">
                        <i class="ri-bank-line me-2 text-success"></i>
                        Payout Bank Details
                    </h4>
                    @if($user->bank_account_number)
                        <span class="badge bg-success-subtle text-success">
                            <i class="ri-check-line me-1"></i> Configured
                        </span>
                    @else
                        <span class="badge bg-warning-subtle text-warning">
                            <i class="ri-alert-line me-1"></i> Not Set
                        </span>
                    @endif
                </div>
                <div class="card-body">

                    <div class="alert alert-info p-3 mb-4" style="font-size:13px;">
                        <i class="ri-information-line me-2"></i>
                        These details are used to process rent payouts to your account.
                        Make sure the account name matches your bank records exactly.
                    </div>

                    <form method="POST" action="{{ route($routePrefix . '.profile.bank') }}">
                        @csrf @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Bank Name <span class="text-danger">*</span>
                                </label>
                                <select name="bank_name" class="form-select" required>
                                    <option value="">— Select Bank —</option>
                                    @foreach([
                                        'Access Bank','Citibank Nigeria','EcoBank Nigeria',
                                        'Fidelity Bank','First Bank of Nigeria',
                                        'First City Monument Bank (FCMB)',
                                        'Guaranty Trust Bank (GTB)','Heritage Bank',
                                        'Jaiz Bank','Keystone Bank','Kuda Bank',
                                        'Opay','Palmpay','Polaris Bank',
                                        'Providus Bank','Stanbic IBTC Bank',
                                        'Standard Chartered Bank','Sterling Bank',
                                        'SunTrust Bank','Union Bank of Nigeria',
                                        'United Bank for Africa (UBA)',
                                        'Unity Bank','VFD Microfinance Bank',
                                        'Wema Bank','Zenith Bank',
                                    ] as $bank)
                                        <option value="{{ $bank }}"
                                                {{ old('bank_name', $user->bank_name) === $bank ? 'selected' : '' }}>
                                            {{ $bank }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Account Number <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="bank_account_number"
                                       value="{{ old('bank_account_number', $user->bank_account_number) }}"
                                       class="form-control"
                                       placeholder="10-digit NUBAN number"
                                       maxlength="10"
                                       pattern="[0-9]{10}"
                                       required>
                                <p class="text-muted small mt-1 mb-0">
                                    Must be exactly 10 digits
                                </p>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Account Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="bank_account_name"
                                       value="{{ old('bank_account_name', $user->bank_account_name) }}"
                                       class="form-control"
                                       placeholder="Full name as it appears on your bank account"
                                       required>
                                <p class="text-muted small mt-1 mb-0">
                                    Must match your bank records exactly
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line me-2"></i>
                                Save Bank Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Change Password --}}
        <div class="{{ $isTenant ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30' : 'card mb-4' }}">
            @unless($isTenant)
                <div class="card-header">
                    <h4 class="card-title mb-0">Change Password</h4>
                </div>
                <div class="card-body">
            @else
                <h5 class="title fz17 mb25">Change Password</h5>
            @endunless

            <form method="POST" action="{{ route($routePrefix . '.profile.password') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            Current Password
                        </label>
                        <input type="password" name="current_password"
                               class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                               required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            New Password
                        </label>
                        <input type="password" name="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold' }}">
                            Confirm New Password
                        </label>
                        <input type="password" name="password_confirmation"
                               class="form-control" required>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit"
                            class="{{ $isTenant ? 'ud-btn btn-white2' : 'btn btn-outline-secondary' }}">
                        @if($isTenant)
                            Update Password
                        @else
                            <i class="ri-lock-line me-2"></i> Update Password
                        @endif
                    </button>
                </div>
            </form>

            @unless($isTenant)</div>@endunless
        </div>

    </div>
</div>

@endsection