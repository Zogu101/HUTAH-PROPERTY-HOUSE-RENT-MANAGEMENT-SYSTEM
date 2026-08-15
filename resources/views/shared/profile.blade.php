{{--
|--------------------------------------------------------------------------
| Shared — Profile Page (all three roles)
|--------------------------------------------------------------------------
| Route: GET /profile
| Controller: ProfileController@show
--}}
@php
    $layout = auth()->user()->isLandlord() ? 'layouts.landlord'
        : (auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.tenant');
    $isTenant   = auth()->user()->isTenant();
    $isLandlord = auth()->user()->isLandlord();
@endphp

@extends($layout)

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection

@section('content')

@if($isTenant)
    <div class="row pb30">
        <div class="col-lg-12">
            <div class="dashboard_title_area">
                <h2>My Profile</h2>
                <p class="text">Update your personal details and change your password.</p>
            </div>
        </div>
    </div>
@endif

@php
    $cardClass  = $isTenant ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30' : 'card mb-4';
    $btnClass   = $isTenant ? 'ud-btn btn-thm bdrs60' : 'btn btn-primary';
    $btn2Class  = $isTenant ? 'ud-btn btn-white2 bdrs60' : 'btn btn-outline-secondary';
    $inputClass = 'form-control';
    $labelClass = $isTenant ? 'form-label fw600 dark-color' : 'form-label fw-semibold';
@endphp

<div class="row g-4">

    {{-- LEFT — Avatar + Basic Info --}}
    <div class="col-xl-4">
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-header"><h4 class="card-title mb-0">Profile Photo</h4></div>
                <div class="card-body">
            @endif

            <div class="text-center mb-4">
                <div class="position-relative d-inline-block">
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}"
                             alt=""
                             class="rounded-circle"
                             style="width:100px;height:100px;object-fit:cover;">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center
                                    text-white fw-bold mx-auto"
                             style="width:100px;height:100px;font-size:36px;
                                    background:{{ $isLandlord ? '#0d6efd' : '#198754' }};">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <p class="{{ $isTenant ? 'fw600 dark-color' : 'fw-semibold' }} fz16 mb-1 mt-3">
                    {{ $user->name }}
                </p>
                <span class="badge {{ $isLandlord ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }} px-3 py-2">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            {{-- Photo upload --}}
            <form method="POST"
                  action="{{ route('profile.photo') }}"
                  enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <input type="file"
                           name="photo"
                           id="photoUpload"
                           class="{{ $inputClass }}"
                           accept="image/jpeg,image/png,image/jpg,image/webp">
                </div>
                <button type="submit" class="{{ $btn2Class }} w-100">
                    @if($isTenant)
                        Upload Photo <i class="fal fa-upload ml5"></i>
                    @else
                        <i class="ri-upload-2-line me-2"></i> Upload Photo
                    @endif
                </button>
            </form>

            @if(!$isTenant)</div>@endif

        </div>

        {{-- Screening score (tenant only) --}}
        @if($isTenant)
            @php $score = $user->getScreeningScore(); $badge = $user->getScreeningBadge(); @endphp
            <div class="{{ $cardClass }}">
                <h5 class="{{ $isTenant ? 'title fz16' : 'card-title' }} mb20">
                    Tenant Profile Score
                </h5>
                <div class="text-center mb-3">
                    <div class="fz32 fw600" style="color:{{ $score >= 80 ? '#27ae60' : ($score >= 50 ? '#f39c12' : '#e74c3c') }};">
                        {{ $score }}%
                    </div>
                    <span class="badge fz12 {{ $score >= 80 ? 'bg-success' : ($score >= 50 ? 'bg-warning' : 'bg-danger') }} bg-opacity-10
                                 {{ $score >= 80 ? 'text-success' : ($score >= 50 ? 'text-warning' : 'text-danger') }}">
                        {{ $badge['label'] }}
                    </span>
                </div>
                <div class="progress mb-3" style="height:8px;">
                    <div class="progress-bar {{ $score >= 80 ? 'bg-success' : ($score >= 50 ? 'bg-warning' : 'bg-danger') }}"
                         style="width:{{ $score }}%"></div>
                </div>
                <p class="text fz12 mb0">
                    A higher score increases your chance of application approval.
                    Complete your profile to improve your score.
                </p>
            </div>
        @endif
    </div>

    {{-- RIGHT — Profile Form + Password --}}
    <div class="col-xl-8">

        {{-- Profile Info --}}
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-header"><h4 class="card-title mb-0">Personal Information</h4></div>
                <div class="card-body">
            @else
                <h5 class="title fz17 mb25">Personal Information</h5>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="{{ $labelClass }}" for="name">Full Name</label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="{{ $inputClass }} {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $labelClass }}">Email</label>
                        <input type="email" value="{{ $user->email }}"
                               class="{{ $inputClass }} bg-light" disabled>
                        <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz12 mt-1 mb-0">
                            Email cannot be changed
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $labelClass }}" for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               class="{{ $inputClass }}"
                               placeholder="e.g. 08012345678">
                    </div>
                    @if($isTenant)
                        <div class="col-md-6">
                            <label class="{{ $labelClass }}" for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth"
                                   value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                                   class="{{ $inputClass }}">
                        </div>
                        <div class="col-md-6">
                            <label class="{{ $labelClass }}" for="national_id">National ID / NIN</label>
                            <input type="text" id="national_id" name="national_id"
                                   value="{{ old('national_id', $user->national_id) }}"
                                   class="{{ $inputClass }}"
                                   placeholder="e.g. 12345678901">
                        </div>
                        <div class="col-md-6">
                            <label class="{{ $labelClass }}" for="income_range">Income Range</label>
                            <select id="income_range" name="income_range" class="{{ $inputClass }}">
                                <option value="">— Select —</option>
                                @foreach([
                                    'Below ₦50,000','₦50,000 – ₦100,000',
                                    '₦100,000 – ₦300,000','₦300,000 – ₦500,000',
                                    'Above ₦500,000'
                                ] as $range)
                                    <option value="{{ $range }}"
                                            {{ old('income_range', $user->income_range) === $range ? 'selected' : '' }}>
                                        {{ $range }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="{{ $labelClass }}" for="current_address">Current Address</label>
                            <textarea id="current_address" name="current_address"
                                      class="{{ $inputClass }}" rows="2"
                                      placeholder="Your current residential address">{{ old('current_address', $user->current_address) }}</textarea>
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <button type="submit" class="{{ $btnClass }}">
                        @if($isTenant)
                            Save Changes <i class="fal fa-arrow-right-long"></i>
                        @else
                            <i class="ri-save-line me-2"></i> Save Changes
                        @endif
                    </button>
                </div>
            </form>

            @if(!$isTenant)</div>@endif
        </div>

        {{-- Change Password --}}
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-header"><h4 class="card-title mb-0">Change Password</h4></div>
                <div class="card-body">
            @else
                <h5 class="title fz17 mb25">Change Password</h5>
            @endif

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="{{ $labelClass }}" for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password"
                               class="{{ $inputClass }} {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                               required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $labelClass }}" for="password">New Password</label>
                        <input type="password" id="password" name="password"
                               class="{{ $inputClass }} {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="{{ $labelClass }}" for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation"
                               name="password_confirmation"
                               class="{{ $inputClass }}" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="{{ $btn2Class }}">
                        @if($isTenant)
                            Update Password
                        @else
                            <i class="ri-lock-line me-2"></i> Update Password
                        @endif
                    </button>
                </div>
            </form>

            @if(!$isTenant)</div>@endif
        </div>

    </div>
</div>

@endsection