{{--
|--------------------------------------------------------------------------
| Admin — My Profile
|--------------------------------------------------------------------------
| File: resources/views/admin/profile.blade.php
| Route: GET /admin/profile → name('admin.profile')
|        PUT /admin/profile → name('admin.profile.update')
|        POST /admin/profile/photo → name('admin.profile.photo')
|        PUT /admin/profile/password → name('admin.profile.password')
--}}
@extends('layouts.admin')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection

@section('content')

<div class="row g-4">

    {{-- LEFT — Avatar + Photo Upload --}}
    <div class="col-xl-4">

        {{-- Profile Card --}}
        <div class="card mb-4">
            <div class="card-body text-center py-4">

                {{-- Avatar --}}
                <div class="position-relative d-inline-block mb-3">
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}"
                             alt="{{ $user->name }}"
                             class="rounded-circle"
                             style="width:90px;height:90px;object-fit:cover;
                                    border:3px solid #dee2e6;">
                    @else
                        <div class="rounded-circle bg-danger d-flex align-items-center
                                    justify-content-center text-white fw-bold mx-auto"
                             style="width:90px;height:90px;font-size:32px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <h5 class="fw-semibold mb-1">{{ $user->name }}</h5>
                <p class="text-muted fz13 mb-2">{{ $user->email }}</p>
                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                    Super Admin
                </span>
            </div>

            {{-- Photo Upload --}}
            <div class="card-footer border-top">
                <form method="POST"
                      action="{{ route('admin.profile.photo') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Upload Profile Photo
                        </label>
                        <input type="file"
                               name="photo"
                               class="form-control form-control-sm"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               required>
                        <p class="text-muted fz11 mt-1 mb-0">
                            JPG, PNG or WEBP — Max 2MB
                        </p>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                        <i class="ri-upload-2-line me-1"></i> Update Photo
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- RIGHT — Edit Info + Change Password --}}
    <div class="col-xl-8">

        {{-- Personal Info --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Personal Information</h4>
            </div>
            <div class="card-body">

                @if($errors->has('name') || $errors->has('phone'))
                    <div class="alert alert-danger mb-3">
                        @foreach($errors->only(['name','phone']) as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="name">
                                Full Name
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   value="{{ $user->email }}"
                                   class="form-control bg-light"
                                   disabled>
                            <p class="text-muted fz12 mt-1 mb-0">
                                Email cannot be changed
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="phone">
                                Phone Number
                            </label>
                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   class="form-control"
                                   placeholder="e.g. 08012345678">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Change Password</h4>
            </div>
            <div class="card-body">

                @if($errors->has('current_password') || $errors->has('password'))
                    <div class="alert alert-danger mb-3">
                        @foreach($errors->only(['current_password','password']) as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" for="current_password">
                                Current Password
                            </label>
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                   required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="password">
                                New Password
                            </label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="password_confirmation">
                                Confirm New Password
                            </label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="ri-lock-line me-2"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection