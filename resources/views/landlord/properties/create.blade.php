{{--
|--------------------------------------------------------------------------
| Add Property — Full Form
|--------------------------------------------------------------------------
| Landlord fills in all property details here.
| On submit → POST /landlord/properties → PropertyController@store
| The property is created as 'draft' and the landlord can publish later.
--}}
@extends('layouts.landlord')

@section('title', 'Add Property')
@section('page_title', 'Add New Property')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.properties.index') }}">Properties</a>
    </li>
    <li class="breadcrumb-item active">Add Property</li>
@endsection

@section('content')

<form method="POST"
      action="{{ route('landlord.properties.store') }}"
      enctype="multipart/form-data"
      id="addPropertyForm">
@csrf

<div class="row">

    {{-- ================================================================
         LEFT COLUMN — Main Property Details
    ================================================================ --}}
    <div class="col-xl-8">

        {{-- ── BASIC INFORMATION ─────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-information-line me-2 text-primary"></i>
                    Basic Information
                </h4>
            </div>
            <div class="card-body">

                {{-- Property Title --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="title">
                        Property Title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                           placeholder="e.g. Spacious 3-Bedroom Flat in Lekki Phase 1"
                           maxlength="100"
                           required>
                    {{-- Character counter --}}
                    <div class="d-flex justify-content-between mt-1">
                        @error('title')
                            <p class="text-danger small mb-0">{{ $message }}</p>
                        @else
                            <p class="text-muted small mb-0">Make it descriptive and appealing</p>
                        @enderror
                        <span class="text-muted small" id="titleCount">0/100</span>
                    </div>
                </div>

                {{-- Property Type --}}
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
                            'Self-Contained',
                            '1-Bedroom Flat',
                            '2-Bedroom Flat',
                            '3-Bedroom Flat',
                            '4-Bedroom Flat',
                            '5-Bedroom Flat',
                            'Mini Flat',
                            'Studio Apartment',
                            'Duplex',
                            'Terraced Duplex',
                            'Semi-Detached Duplex',
                            'Detached Duplex',
                            'Bungalow',
                            'Detached Bungalow',
                            'Semi-Detached Bungalow',
                            'Townhouse',
                            'Penthouse',
                            'Mansion',
                            'Room & Parlour',
                            'Single Room',
                        ] as $type)
                            <option value="{{ $type }}"
                                    {{ old('property_type') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('property_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="description">
                        Description <span class="text-danger">*</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="5"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Describe your property — location highlights, nearby amenities, unique features, access roads, security, etc. (minimum 50 characters)"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text-muted small mt-1 mb-0">Minimum 50 characters. Be detailed to attract the right tenants.</p>
                    @enderror
                </div>

            </div>
        </div>
        {{-- END Basic Info --}}


        {{-- ── LOCATION ───────────────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-map-pin-line me-2 text-primary"></i>
                    Location
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    {{-- State --}}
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
                                        {{ old('state') === $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- City / Area --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="city">
                            City / Area <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="city"
                               name="city"
                               value="{{ old('city') }}"
                               class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Lekki Phase 1, Wuse Zone 5"
                               required>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Full Address --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="address">
                        Full Address <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="address"
                           name="address"
                           value="{{ old('address') }}"
                           class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 12 Admiralty Way, Lekki Phase 1, Lagos"
                           required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text-muted small mt-1 mb-0">Full street address. Only shown to approved tenants.</p>
                    @enderror
                </div>

            </div>
        </div>
        {{-- END Location --}}


        {{-- ── FINANCIAL TERMS ────────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-money-dollar-circle-line me-2 text-primary"></i>
                    Financial Terms
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    {{-- Rent Amount --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="rent_amount">
                            Rent Amount (₦) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="rent_amount"
                                   name="rent_amount"
                                   value="{{ old('rent_amount') }}"
                                   class="form-control {{ $errors->has('rent_amount') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. 150000"
                                   min="1000"
                                   step="500"
                                   required>
                            @error('rent_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Rent Frequency --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold" for="rent_frequency">
                            Payment Frequency <span class="text-danger">*</span>
                        </label>
                        <select id="rent_frequency"
                                name="rent_frequency"
                                class="form-select {{ $errors->has('rent_frequency') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select —</option>
                            <option value="monthly"     {{ old('rent_frequency') === 'monthly'     ? 'selected' : '' }}>Monthly</option>
                            <option value="quarterly"   {{ old('rent_frequency') === 'quarterly'   ? 'selected' : '' }}>Quarterly (Every 3 months)</option>
                            <option value="bi_annually" {{ old('rent_frequency') === 'bi_annually' ? 'selected' : '' }}>Bi-Annually (Every 6 months)</option>
                            <option value="annually"    {{ old('rent_frequency') === 'annually'    ? 'selected' : '' }}>Annually (Every year)</option>
                        </select>
                        @error('rent_frequency')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Caution Deposit --}}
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
                                   value="{{ old('caution_deposit') }}"
                                   class="form-control {{ $errors->has('caution_deposit') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. 50000"
                                   min="0"
                                   step="500">
                            @error('caution_deposit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <p class="text-muted small mt-1 mb-0">Refundable security deposit</p>
                    </div>

                    {{-- Service Charge --}}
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
                                   value="{{ old('service_charge') }}"
                                   class="form-control {{ $errors->has('service_charge') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. 10000"
                                   min="0"
                                   step="500">
                            @error('service_charge')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <p class="text-muted small mt-1 mb-0">Estate dues, generator, security levy, etc.</p>
                    </div>
                </div>

                {{-- Late Payment Penalty --}}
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
                                <option value="percentage" {{ old('late_penalty_type') === 'percentage' ? 'selected' : '' }}>
                                    Percentage of rent per week
                                </option>
                                <option value="fixed" {{ old('late_penalty_type') === 'fixed' ? 'selected' : '' }}>
                                    Fixed amount per week
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6" id="penaltyValueWrapper"
                             style="{{ old('late_penalty_type') ? '' : 'display:none;' }}">
                            <label class="form-label fw-semibold" for="late_penalty_value">
                                Penalty Value
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" id="penaltySymbol">
                                    {{ old('late_penalty_type') === 'fixed' ? '₦' : '%' }}
                                </span>
                                <input type="number"
                                       id="late_penalty_value"
                                       name="late_penalty_value"
                                       value="{{ old('late_penalty_value') }}"
                                       class="form-control {{ $errors->has('late_penalty_value') ? 'is-invalid' : '' }}"
                                       placeholder="e.g. 5"
                                       min="0"
                                       step="0.01">
                                @error('late_penalty_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <p class="text-muted small mt-1 mb-0" id="penaltyHint">
                                Applied per week after the due date
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        {{-- END Financial Terms --}}


        {{-- ── PROPERTY DETAILS ───────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-home-gear-line me-2 text-primary"></i>
                    Property Details
                </h4>
            </div>
            <div class="card-body">

                <div class="row">
                    {{-- Bedrooms --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="bedrooms">
                            Bedrooms <span class="text-danger">*</span>
                        </label>
                        <select id="bedrooms" name="bedrooms"
                                class="form-select {{ $errors->has('bedrooms') ? 'is-invalid' : '' }}"
                                required>
                            <option value="0" {{ old('bedrooms', 1) == 0 ? 'selected' : '' }}>Self-Contained</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('bedrooms', 1) == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i === 1 ? 'Bedroom' : 'Bedrooms' }}
                                </option>
                            @endfor
                        </select>
                        @error('bedrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Bathrooms --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="bathrooms">
                            Bathrooms <span class="text-danger">*</span>
                        </label>
                        <select id="bathrooms" name="bathrooms"
                                class="form-select {{ $errors->has('bathrooms') ? 'is-invalid' : '' }}"
                                required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('bathrooms', 1) == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i === 1 ? 'Bathroom' : 'Bathrooms' }}
                                </option>
                            @endfor
                        </select>
                        @error('bathrooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Max Occupants --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold" for="max_occupants">
                            Max Occupants <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="max_occupants"
                               name="max_occupants"
                               value="{{ old('max_occupants', 2) }}"
                               class="form-control {{ $errors->has('max_occupants') ? 'is-invalid' : '' }}"
                               min="1" max="50" required>
                        @error('max_occupants') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Furnishing --}}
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
                                           {{ old('furnishing', 'unfurnished') === $val ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label" for="furnishing_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('furnishing') <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Pet Policy --}}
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
                                           {{ old('pet_policy', 'not_allowed') === $val ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label" for="pet_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('pet_policy') <p class="text-danger small mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Available From --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="available_from">
                        Available From <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           id="available_from"
                           name="available_from"
                           value="{{ old('available_from', date('Y-m-d')) }}"
                           class="form-control {{ $errors->has('available_from') ? 'is-invalid' : '' }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('available_from')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text-muted small mt-1 mb-0">Date the property will be ready for occupancy</p>
                    @enderror
                </div>

                {{-- House Rules --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="rules">
                        House Rules
                        <span class="text-muted fw-normal small">(optional)</span>
                    </label>
                    <textarea id="rules"
                              name="rules"
                              rows="4"
                              class="form-control {{ $errors->has('rules') ? 'is-invalid' : '' }}"
                              placeholder="e.g. No parties after 10pm. No smoking indoors. Generator usage from 6pm–11pm only.">{{ old('rules') }}</textarea>
                    @error('rules')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <p class="text-muted small mt-1 mb-0">Clear rules help tenants decide if the property is right for them</p>
                    @enderror
                </div>

            </div>
        </div>
        {{-- END Property Details --}}


        {{-- ── AMENITIES ───────────────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-service-line me-2 text-primary"></i>
                    Amenities & Features
                </h4>
            </div>
            <div class="card-body">

                @if($amenities->isEmpty())
                    <p class="text-muted">No amenities configured yet. The Super Admin can add them.</p>
                @else
                    @foreach($amenities as $category => $categoryAmenities)
                        <div class="mb-4">
                            <h6 class="fw-semibold text-muted text-uppercase mb-3 fz12"
                                style="letter-spacing:1px;">
                                {{ $category ?? 'General' }}
                            </h6>
                            <div class="row g-2">
                                @foreach($categoryAmenities as $amenity)
                                    <div class="col-xl-3 col-md-4 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="amenities[]"
                                                   id="amenity_{{ $amenity->id }}"
                                                   value="{{ $amenity->id }}"
                                                   {{ in_array($amenity->id, old('amenities', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label fz13"
                                                   for="amenity_{{ $amenity->id }}">
                                                @if($amenity->icon)
                                                    <i class="{{ $amenity->icon }} me-1"></i>
                                                @endif
                                                {{ $amenity->name }}
                                            </label>
                                        </div>
                                    </div>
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
        {{-- END Amenities --}}

    </div>
    {{-- END LEFT COLUMN --}}


    {{-- ================================================================
         RIGHT COLUMN — Photos + Submit
    ================================================================ --}}
    <div class="col-xl-4">

        {{-- ── PHOTO UPLOAD ─────────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-image-line me-2 text-primary"></i>
                    Property Photos
                </h4>
            </div>
            <div class="card-body">

                {{-- Drop zone --}}
                <div id="photoDropZone"
                     class="border-2 border-dashed rounded p-4 text-center mb-3"
                     style="border: 2px dashed #dee2e6; cursor: pointer; transition: border-color 0.2s;"
                     onclick="document.getElementById('photoInput').click()"
                     ondragover="event.preventDefault(); this.style.borderColor='#0d6efd';"
                     ondragleave="this.style.borderColor='#dee2e6';"
                     ondrop="handleDrop(event)">
                    <i class="ri-upload-cloud-line fs-36 text-muted d-block mb-2"></i>
                    <p class="mb-1 fw-semibold text-dark">Click to upload or drag & drop</p>
                    <p class="text-muted small mb-0">
                        JPG, PNG, WEBP — Max 3MB per photo — Up to 10 photos<br>
                        <span class="text-primary">First photo will be the cover image</span>
                    </p>
                </div>

                {{-- Hidden file input (accepts multiple) --}}
                <input type="file"
                       id="photoInput"
                       name="photos[]"
                       multiple
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="d-none"
                       onchange="previewPhotos(this)">

                @error('photos')
                    <p class="text-danger small">{{ $message }}</p>
                @enderror
                @error('photos.*')
                    <p class="text-danger small">{{ $message }}</p>
                @enderror

                {{-- Photo preview grid --}}
                <div id="photoPreviewGrid"
                     class="row g-2 mt-2"
                     style="display:none !important;">
                </div>

                <p class="text-muted small mt-2 mb-0" id="photoCount"></p>

            </div>
        </div>

        {{-- ── PUBLISH STATUS ───────────────────────────────────────── --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-settings-4-line me-2 text-primary"></i>
                    Listing Status
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3 p-3">
                    <i class="ri-information-line me-2"></i>
                    <strong>Draft Mode:</strong> Your property will be saved as a draft.
                    It won't be visible to tenants until you publish it.
                </div>
                <p class="text-muted small mb-0">
                    You can publish from <strong>My Properties</strong> after adding
                    at least one photo.
                </p>
            </div>
        </div>

        {{-- ── SUBMIT BUTTON ────────────────────────────────────────── --}}
        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="submit"
                            class="btn btn-primary btn-lg"
                            id="submitBtn">
                        <i class="ri-save-line me-2"></i>
                        Save as Draft
                    </button>
                    <a href="{{ route('landlord.properties.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>

        {{-- ── TIPS ─────────────────────────────────────────────────── --}}
        <div class="card bg-primary bg-opacity-10 border-0">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="ri-lightbulb-line me-1 text-primary"></i>
                    Tips for a Great Listing
                </h6>
                <ul class="text-muted small mb-0" style="padding-left: 1.2rem;">
                    <li class="mb-1">Use a descriptive title with key features</li>
                    <li class="mb-1">Upload bright, clear photos from multiple angles</li>
                    <li class="mb-1">Be honest about the property's condition</li>
                    <li class="mb-1">List all amenities to attract quality tenants</li>
                    <li class="mb-1">Set a competitive price for your area</li>
                    <li>Clear house rules prevent future conflicts</li>
                </ul>
            </div>
        </div>

    </div>
    {{-- END RIGHT COLUMN --}}

</div>
{{-- END ROW --}}

</form>

@endsection


@push('scripts')
<script>
/**
 * Character counter for the title field.
 * Updates in real-time as the user types.
 */
document.getElementById('title').addEventListener('input', function () {
    document.getElementById('titleCount').textContent = this.value.length + '/100';
});

/**
 * Late penalty toggle.
 * Shows/hides the penalty value field and updates the symbol (% or ₦)
 * based on the selected penalty type.
 */
function togglePenaltyValue(type) {
    const wrapper = document.getElementById('penaltyValueWrapper');
    const symbol  = document.getElementById('penaltySymbol');
    const hint    = document.getElementById('penaltyHint');

    if (!type) {
        wrapper.style.display = 'none';
        document.getElementById('late_penalty_value').value = '';
        return;
    }

    wrapper.style.display = 'block';

    if (type === 'percentage') {
        symbol.textContent = '%';
        hint.textContent   = 'Percentage of monthly rent, charged per week late';
    } else {
        symbol.textContent = '₦';
        hint.textContent   = 'Fixed Naira amount charged per week late';
    }
}

/**
 * Photo Preview System
 * --------------------
 * Shows thumbnails of selected photos before upload.
 * Marks the first photo as "Cover".
 * Allows removing photos before submission.
 */
let selectedFiles = []; // Track selected files globally

function previewPhotos(input) {
    const files = Array.from(input.files);

    if (files.length + selectedFiles.length > 10) {
        alert('You can upload a maximum of 10 photos.');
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

    if (files.length + selectedFiles.length > 10) {
        alert('You can upload a maximum of 10 photos.');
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
    count.textContent  = selectedFiles.length + ' photo(s) selected';

    selectedFiles.forEach((file, index) => {
        const reader  = new FileReader();
        reader.onload = function (e) {
            const col = document.createElement('div');
            col.className = 'col-6';
            col.innerHTML = `
                <div class="position-relative rounded overflow-hidden"
                     style="height: 90px;">
                    <img src="${e.target.result}"
                         class="w-100 h-100"
                         style="object-fit: cover;">
                    ${index === 0
                        ? '<span class="position-absolute top-0 start-0 badge bg-primary m-1 fs-11">Cover</span>'
                        : ''}
                    <button type="button"
                            class="position-absolute top-0 end-0 btn btn-danger btn-sm m-1 p-0"
                            style="width:22px;height:22px;font-size:12px;line-height:1;"
                            onclick="removePhoto(${index})">
                        &times;
                    </button>
                </div>
            `;
            grid.appendChild(col);
        };
        reader.readAsDataURL(file);
    });

    // Rebuild the file input with current selected files
    rebuildFileInput();
}

function removePhoto(index) {
    selectedFiles.splice(index, 1);
    renderPreviews();
}

function rebuildFileInput() {
    // We can't directly assign to a FileList, so we use a DataTransfer
    const dt    = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('photoInput').files = dt.files;
}

/**
 * Prevent double submission.
 */
document.getElementById('addPropertyForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
});
</script>
@endpush