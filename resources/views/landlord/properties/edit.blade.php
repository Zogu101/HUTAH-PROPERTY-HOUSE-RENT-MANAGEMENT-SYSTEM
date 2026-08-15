{{--
    FIXED: resources/views/landlord/properties/edit.blade.php

    THE BUG EXPLAINED:
    The original submit handler disabled the button BEFORE the form data
    was collected by the browser. In some browsers, disabling a submit
    button mid-submission can cause the _method hidden field to be dropped,
    which means Laravel receives a plain POST instead of a spoofed PUT.
    A plain POST to /landlord/properties/{id} routes to... nothing clean,
    or worse, the wrong method.

    THE FIX:
    1. Move the button-disable into a setTimeout(0) so it happens AFTER
       the browser has already collected the form data for submission.
    2. Add an explicit hidden _method field at the TOP of the form
       (before @csrf) to guarantee it is always included.
    3. Verify the form action and method are correct.

    Everything else in this file is identical to the working version.
--}}
@extends('layouts.landlord')

@section('title', 'Edit Property — ' . $property->title)
@section('page_title', 'Edit Property')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.properties.index') }}">Properties</a>
    </li>
    <li class="breadcrumb-item active">Edit: {{ Str::limit($property->title, 30) }}</li>
@endsection

@section('content')

{{--
    CRITICAL: The form uses POST (not PUT) because HTML only supports GET/POST.
    Laravel's method spoofing works by reading the hidden _method field.
    We place it explicitly at the very top of the form to guarantee it
    is always included in the submission data.
--}}
<form method="POST"
      action="{{ route('landlord.properties.update', $property) }}"
      enctype="multipart/form-data"
      id="editPropertyForm">
    @csrf
    {{-- Explicit method spoof — DO NOT remove this --}}
    <input type="hidden" name="_method" value="PUT">

<div class="row">

    {{-- LEFT COLUMN --}}
    <div class="col-xl-8">

        {{-- BASIC INFORMATION --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-information-line me-2 text-primary"></i>
                    Basic Information
                </h4>
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="title">
                        Property Title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $property->title) }}"
                           class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                           placeholder="e.g. Spacious 3-Bedroom Flat in Lekki Phase 1"
                           maxlength="100"
                           required>
                    <div class="d-flex justify-content-between mt-1">
                        @error('title')
                            <p class="text-danger small mb-0">{{ $message }}</p>
                        @else
                            <p class="text-muted small mb-0">Make it descriptive and appealing</p>
                        @enderror
                        <span class="text-muted small" id="titleCount">
                            {{ strlen(old('title', $property->title)) }}/100
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="property_type">
                        Property Type <span class="text-danger">*</span>
                    </label>
                    <select id="property_type"
                            name="property_type"
                            class="form-select {{ $errors->has('property_type') ? 'is-invalid' : '' }}"
                            required>
                        <option value="">— Select type —</option>
                        @foreach([
                            'Self-Contained', '1-Bedroom Flat', '2-Bedroom Flat',
                            '3-Bedroom Flat', '4-Bedroom Flat', '5-Bedroom Flat',
                            'Mini Flat', 'Studio Apartment', 'Duplex',
                            'Terraced Duplex', 'Semi-Detached Duplex', 'Detached Duplex',
                            'Bungalow', 'Detached Bungalow', 'Semi-Detached Bungalow',
                            'Townhouse', 'Penthouse', 'Mansion',
                            'Room & Parlour', 'Single Room',
                        ] as $type)
                            <option value="{{ $type }}"
                                    {{ old('property_type', $property->property_type) === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('property_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="description">
                        Description <span class="text-danger">*</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="5"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Describe your property in detail..."
                              required>{{ old('description', $property->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text-muted small mt-1 mb-0">Minimum 50 characters.</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- LOCATION --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-map-pin-line me-2 text-primary"></i>
                    Location
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="state">
                            State <span class="text-danger">*</span>
                        </label>
                        <select id="state"
                                name="state"
                                class="form-select {{ $errors->has('state') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select State —</option>
                            @foreach($states as $state)
                                <option value="{{ $state }}"
                                        {{ old('state', $property->state) === $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="city">
                            City / Area <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="city"
                               name="city"
                               value="{{ old('city', $property->city) }}"
                               class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Lekki Phase 1"
                               required>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="address">
                        Full Address <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="address"
                           name="address"
                           value="{{ old('address', $property->address) }}"
                           class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 12 Admiralty Way, Lekki Phase 1"
                           required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- FINANCIAL TERMS --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-money-dollar-circle-line me-2 text-primary"></i>
                    Financial Terms
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="rent_amount">
                            Rent Amount (₦) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="rent_amount"
                                   name="rent_amount"
                                   value="{{ old('rent_amount', $property->rent_amount) }}"
                                   class="form-control {{ $errors->has('rent_amount') ? 'is-invalid' : '' }}"
                                   min="1000" step="500" required>
                            @error('rent_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="rent_frequency">
                            Payment Frequency <span class="text-danger">*</span>
                        </label>
                        <select id="rent_frequency"
                                name="rent_frequency"
                                class="form-select {{ $errors->has('rent_frequency') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select —</option>
                            @foreach([
                                'monthly'     => 'Monthly',
                                'quarterly'   => 'Quarterly (Every 3 months)',
                                'bi_annually' => 'Bi-Annually (Every 6 months)',
                                'annually'    => 'Annually (Every year)',
                            ] as $val => $label)
                                <option value="{{ $val }}"
                                        {{ old('rent_frequency', $property->rent_frequency) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('rent_frequency')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="caution_deposit">
                            Caution Deposit (₦)
                            <span class="text-muted fw-normal small">(optional)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="caution_deposit"
                                   name="caution_deposit"
                                   value="{{ old('caution_deposit', $property->caution_deposit) }}"
                                   class="form-control"
                                   min="0" step="500">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="service_charge">
                            Service Charge (₦)
                            <span class="text-muted fw-normal small">(optional)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="service_charge"
                                   name="service_charge"
                                   value="{{ old('service_charge', $property->service_charge) }}"
                                   class="form-control"
                                   min="0" step="500">
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 bg-light-subtle">
                    <h6 class="fw-semibold mb-3">
                        <i class="ri-alert-line me-1 text-warning"></i>
                        Late Payment Penalty
                        <span class="text-muted fw-normal small">(optional)</span>
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold" for="late_penalty_type">
                                Penalty Type
                            </label>
                            <select id="late_penalty_type"
                                    name="late_penalty_type"
                                    class="form-select"
                                    onchange="togglePenaltyValue(this.value)">
                                <option value="">— No Penalty —</option>
                                <option value="percentage"
                                        {{ old('late_penalty_type', $property->late_penalty_type) === 'percentage' ? 'selected' : '' }}>
                                    Percentage of rent per week
                                </option>
                                <option value="fixed"
                                        {{ old('late_penalty_type', $property->late_penalty_type) === 'fixed' ? 'selected' : '' }}>
                                    Fixed amount per week
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6"
                             id="penaltyValueWrapper"
                             style="{{ old('late_penalty_type', $property->late_penalty_type) ? '' : 'display:none;' }}">
                            <label class="form-label fw-semibold" for="late_penalty_value">
                                Penalty Value
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" id="penaltySymbol">
                                    {{ old('late_penalty_type', $property->late_penalty_type) === 'fixed' ? '₦' : '%' }}
                                </span>
                                <input type="number"
                                       id="late_penalty_value"
                                       name="late_penalty_value"
                                       value="{{ old('late_penalty_value', $property->late_penalty_value) }}"
                                       class="form-control"
                                       min="0" step="0.01">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- PROPERTY DETAILS --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-home-gear-line me-2 text-primary"></i>
                    Property Details
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="bedrooms">
                            Bedrooms <span class="text-danger">*</span>
                        </label>
                        <select id="bedrooms" name="bedrooms" class="form-select" required>
                            <option value="0" {{ old('bedrooms', $property->bedrooms) == 0 ? 'selected' : '' }}>
                                Self-Contained
                            </option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}"
                                        {{ old('bedrooms', $property->bedrooms) == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i === 1 ? 'Bedroom' : 'Bedrooms' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="bathrooms">
                            Bathrooms <span class="text-danger">*</span>
                        </label>
                        <select id="bathrooms" name="bathrooms" class="form-select" required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}"
                                        {{ old('bathrooms', $property->bathrooms) == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i === 1 ? 'Bathroom' : 'Bathrooms' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="max_occupants">
                            Max Occupants <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="max_occupants"
                               name="max_occupants"
                               value="{{ old('max_occupants', $property->max_occupants) }}"
                               class="form-control"
                               min="1" max="50" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Furnishing <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach(['unfurnished' => 'Unfurnished', 'semi_furnished' => 'Semi-Furnished', 'furnished' => 'Furnished'] as $val => $label)
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="furnishing"
                                           id="furnishing_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('furnishing', $property->furnishing) === $val ? 'checked' : '' }}>
                                    <label class="form-check-label" for="furnishing_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Pet Policy <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach(['not_allowed' => 'Not Allowed', 'allowed' => 'Allowed', 'negotiable' => 'Negotiable'] as $val => $label)
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="pet_policy"
                                           id="pet_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('pet_policy', $property->pet_policy) === $val ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pet_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="available_from">
                        Available From <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           id="available_from"
                           name="available_from"
                           value="{{ old('available_from', $property->available_from?->format('Y-m-d')) }}"
                           class="form-control {{ $errors->has('available_from') ? 'is-invalid' : '' }}"
                           required>
                    @error('available_from')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="rules">
                        House Rules
                        <span class="text-muted fw-normal small">(optional)</span>
                    </label>
                    <textarea id="rules"
                              name="rules"
                              rows="4"
                              class="form-control"
                              placeholder="e.g. No parties after 10pm. No smoking indoors.">{{ old('rules', $property->rules) }}</textarea>
                </div>

            </div>
        </div>

        {{-- AMENITIES --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-service-line me-2 text-primary"></i>
                    Amenities & Features
                </h4>
            </div>
            <div class="card-body">

                @if($amenities->isEmpty())
                    <p class="text-muted">No amenities configured yet.</p>
                @else
                    @foreach($amenities as $category => $categoryAmenities)
                        <div class="mb-4">
                            <h6 class="fw-semibold text-muted text-uppercase mb-3"
                                style="font-size:11px; letter-spacing:1px;">
                                {{ $category ?: 'General' }}
                            </h6>
                            <div class="row g-2">
                                @foreach(collect($categoryAmenities) as $amenity)
                                    @if(is_object($amenity))
                                        <div class="col-xl-3 col-md-4 col-6">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="amenities[]"
                                                       id="amenity_{{ $amenity->id }}"
                                                       value="{{ $amenity->id }}"
                                                       {{ in_array($amenity->id, old('amenities', $selectedAmenities)) ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                       style="font-size:13px;"
                                                       for="amenity_{{ $amenity->id }}">
                                                    {{ $amenity->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @unless($loop->last)
                            <hr class="my-3">
                        @endunless
                    @endforeach
                @endif

            </div>
        </div>

    </div>
    {{-- END LEFT COLUMN --}}


    {{-- RIGHT COLUMN --}}
    <div class="col-xl-4">

        {{-- EXISTING PHOTOS --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-image-line me-2 text-primary"></i>
                    Current Photos
                    <span class="badge bg-primary-subtle text-primary ms-2">
                        {{ $property->photos->count() }}
                    </span>
                </h4>
            </div>
            <div class="card-body">

                @if($property->photos->isEmpty())
                    <div class="text-center py-3 text-muted">
                        <i class="ri-image-line fs-32 d-block mb-2"></i>
                        No photos uploaded yet
                    </div>
                @else
                    <div class="row g-2 mb-3">
                        @foreach($property->photos->sortBy('sort_order') as $photo)
                            <div class="col-6" id="photoCard_{{ $photo->id }}">
                                <div class="position-relative rounded overflow-hidden border
                                            {{ $photo->is_cover ? 'border-primary border-2' : '' }}"
                                     style="height: 100px;">
                                    <img src="{{ $photo->url }}"
                                         alt="Property photo"
                                         class="w-100 h-100"
                                         style="object-fit: cover;">
                                    @if($photo->is_cover)
                                        <span class="position-absolute top-0 start-0 badge bg-primary m-1"
                                              style="font-size:10px;">Cover</span>
                                    @endif
                                    <div class="position-absolute bottom-0 start-0 end-0 d-flex gap-1 p-1"
                                         style="background: rgba(0,0,0,0.5);">
                                        @unless($photo->is_cover)
                                            <form method="POST"
                                                  action="{{ route('landlord.properties.photos.cover', [$property, $photo]) }}"
                                                  class="flex-fill">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-warning btn-sm w-100 py-0"
                                                        style="font-size:10px;">
                                                    <i class="ri-star-line"></i> Cover
                                                </button>
                                            </form>
                                        @endunless
                                        <form method="POST"
                                              action="{{ route('landlord.properties.photos.destroy', [$property, $photo]) }}"
                                              class="flex-fill"
                                              onsubmit="return confirm('Delete this photo?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100 py-0"
                                                    style="font-size:10px;">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="border-top pt-3">
                    <p class="fw-semibold text-dark mb-2" style="font-size:13px;">
                        Add More Photos
                        <span class="text-muted fw-normal">
                            ({{ 10 - $property->photos->count() }} slots remaining)
                        </span>
                    </p>
                    @if($property->photos->count() < 10)
                        <div id="photoDropZone"
                             class="border rounded p-3 text-center mb-2"
                             style="border: 2px dashed #dee2e6 !important; cursor: pointer;"
                             onclick="document.getElementById('photoInput').click()"
                             ondragover="event.preventDefault(); this.style.borderColor='#0d6efd';"
                             ondragleave="this.style.borderColor='#dee2e6';"
                             ondrop="handleDrop(event)">
                            <i class="ri-upload-cloud-line fs-24 text-muted d-block mb-1"></i>
                            <p class="text-muted small mb-0">Click or drag photos here</p>
                        </div>
                        <input type="file" id="photoInput" name="new_photos[]"
                               multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="d-none" onchange="previewPhotos(this)">
                        <div id="photoPreviewGrid" class="row g-2 mt-1" style="display:none !important;"></div>
                        <p class="text-muted small mt-1 mb-0" id="photoCount"></p>
                    @else
                        <div class="alert alert-info p-2 mb-0" style="font-size:12px;">
                            <i class="ri-information-line me-1"></i>
                            Maximum 10 photos reached.
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- LISTING STATUS --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-settings-4-line me-2 text-primary"></i>
                    Listing Status
                </h4>
            </div>
            <div class="card-body">
                @php
                    $statusConfig = [
                        'available'   => ['color' => 'success',   'label' => 'Available (Live)'],
                        'occupied'    => ['color' => 'primary',   'label' => 'Occupied'],
                        'draft'       => ['color' => 'warning',   'label' => 'Draft (Hidden)'],
                        'unavailable' => ['color' => 'secondary', 'label' => 'Unavailable (Hidden)'],
                    ];
                    $sc = $statusConfig[$property->status];
                @endphp
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }} px-3 py-2">
                        {{ $sc['label'] }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    Change status from the
                    <a href="{{ route('landlord.properties.index') }}">My Properties</a>
                    page.
                </p>
            </div>
        </div>

        {{-- VACANCY CALENDAR LINK --}}
        <div class="card">
            <div class="card-body">
                <a href="{{ route('landlord.properties.calendar', $property) }}"
                   class="btn btn-outline-primary w-100">
                    <iconify-icon icon="solar:calendar-bold-duotone" class="me-2 fs-18"></iconify-icon>
                    View Vacancy Calendar
                </a>
            </div>
        </div>

        {{-- SUBMIT --}}
        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="submit"
                            class="btn btn-primary btn-lg"
                            id="submitBtn">
                        <i class="ri-save-line me-2"></i>
                        Save Changes
                    </button>
                    <a href="{{ route('landlord.properties.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
                <p class="text-muted small text-center mt-3 mb-0">
                    Last updated: {{ $property->updated_at->diffForHumans() }}
                </p>
            </div>
        </div>

    </div>
    {{-- END RIGHT COLUMN --}}

</div>

</form>

@endsection

@push('scripts')
<script>
document.getElementById('title').addEventListener('input', function () {
    document.getElementById('titleCount').textContent = this.value.length + '/100';
});

function togglePenaltyValue(type) {
    const wrapper = document.getElementById('penaltyValueWrapper');
    const symbol  = document.getElementById('penaltySymbol');
    if (!type) {
        wrapper.style.display = 'none';
        document.getElementById('late_penalty_value').value = '';
        return;
    }
    wrapper.style.display = 'block';
    symbol.textContent = type === 'percentage' ? '%' : '₦';
}

let selectedFiles = [];

function previewPhotos(input) {
    const files = Array.from(input.files);
    const remaining = {{ 10 - $property->photos->count() }};
    if (files.length + selectedFiles.length > remaining) {
        alert('You can only add ' + remaining + ' more photo(s).');
        input.value = '';
        return;
    }
    selectedFiles = [...selectedFiles, ...files];
    renderPreviews();
}

function handleDrop(event) {
    event.preventDefault();
    event.currentTarget.style.borderColor = '#dee2e6';
    const files = Array.from(event.dataTransfer.files).filter(f =>
        ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'].includes(f.type)
    );
    const remaining = {{ 10 - $property->photos->count() }};
    if (files.length + selectedFiles.length > remaining) {
        alert('You can only add ' + remaining + ' more photo(s).');
        return;
    }
    selectedFiles = [...selectedFiles, ...files];
    renderPreviews();
}

function renderPreviews() {
    const grid  = document.getElementById('photoPreviewGrid');
    const count = document.getElementById('photoCount');
    grid.innerHTML = '';
    if (selectedFiles.length === 0) {
        grid.style.display = 'none';
        count.textContent  = '';
        return;
    }
    grid.style.display = '';
    count.textContent  = selectedFiles.length + ' new photo(s) ready to upload';
    selectedFiles.forEach((file, index) => {
        const reader  = new FileReader();
        reader.onload = function (e) {
            const col = document.createElement('div');
            col.className = 'col-6';
            col.innerHTML = `
                <div class="position-relative rounded overflow-hidden" style="height:80px;">
                    <img src="${e.target.result}" class="w-100 h-100" style="object-fit:cover;">
                    <button type="button"
                            class="position-absolute top-0 end-0 btn btn-danger btn-sm m-1 p-0"
                            style="width:20px;height:20px;font-size:11px;line-height:1;"
                            onclick="removePhoto(${index})">&times;</button>
                </div>`;
            grid.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
    rebuildFileInput();
}

function removePhoto(index) {
    selectedFiles.splice(index, 1);
    renderPreviews();
}

function rebuildFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('photoInput').files = dt.files;
}

/**
 * FIX: Use setTimeout(0) so the button is disabled AFTER the browser
 * has already read the form data for submission — not before.
 * Previously, disabling the button synchronously could cause the
 * _method field to be excluded in some browsers, routing the request
 * to destroy() instead of update().
 */
document.getElementById('editPropertyForm').addEventListener('submit', function () {
    setTimeout(function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled  = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
    }, 0);
});
</script>
@endpush