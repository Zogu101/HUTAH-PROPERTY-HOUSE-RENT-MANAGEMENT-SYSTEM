{{--
|--------------------------------------------------------------------------
| Tenant — Apply for a Property
|--------------------------------------------------------------------------
| Route: GET /properties/{property}/apply
| Controller: ApplicationController@create
| Only accessible to verified tenants.
--}}
@extends('layouts.app')

@section('title', 'Apply — ' . $property->title)

@section('content')

<section style="padding: 40px 0 60px; margin-top: 80px; background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">

            {{-- ============================================================
                 LEFT — Application Form
            ============================================================ --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4 p-md-5">

                        {{-- Header --}}
                        <div class="mb-4">
                            <h3 class="fw-bold text-dark mb-1">Rental Application</h3>
                            <p class="text-muted">
                                Fill in your details below. The landlord will review your
                                application and get back to you.
                            </p>
                        </div>

                        {{-- Validation errors --}}
                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('applications.store', $property) }}"
                              enctype="multipart/form-data"
                              id="applicationForm">
                        @csrf

                            {{-- ── PERSONAL DETAILS ────────────────────── --}}
                            <div class="border-bottom pb-4 mb-4">
                                <h5 class="fw-semibold mb-3">
                                    <span class="badge bg-primary rounded-circle me-2"
                                          style="width:28px;height:28px;line-height:28px;font-size:13px;">
                                        1
                                    </span>
                                    Personal Details
                                </h5>

                                {{-- Current Address --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="current_address">
                                        Current Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           id="current_address"
                                           name="current_address"
                                           value="{{ old('current_address') }}"
                                           class="form-control {{ $errors->has('current_address') ? 'is-invalid' : '' }}"
                                           placeholder="Where do you currently live?"
                                           required>
                                    @error('current_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-3">
                                    {{-- Occupation --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="occupation">
                                            Occupation <span class="text-danger">*</span>
                                        </label>
                                        <select id="occupation"
                                                name="occupation"
                                                class="form-select {{ $errors->has('occupation') ? 'is-invalid' : '' }}"
                                                onchange="toggleEmployer(this.value)"
                                                required>
                                            <option value="">— Select —</option>
                                            <option value="employed"      {{ old('occupation') === 'employed'      ? 'selected' : '' }}>Employed</option>
                                            <option value="self_employed" {{ old('occupation') === 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                                            <option value="student"       {{ old('occupation') === 'student'       ? 'selected' : '' }}>Student</option>
                                            <option value="unemployed"    {{ old('occupation') === 'unemployed'    ? 'selected' : '' }}>Unemployed</option>
                                        </select>
                                        @error('occupation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Employer Name (shown only if employed/self-employed) --}}
                                    <div class="col-md-6" id="employerWrapper"
                                         style="{{ in_array(old('occupation'), ['employed','self_employed']) ? '' : 'display:none;' }}">
                                        <label class="form-label fw-semibold" for="employer_name">
                                            Employer / Business Name
                                        </label>
                                        <input type="text"
                                               id="employer_name"
                                               name="employer_name"
                                               value="{{ old('employer_name') }}"
                                               class="form-control"
                                               placeholder="Company or business name">
                                    </div>
                                </div>
                            </div>

                            {{-- ── FINANCIAL INFO ──────────────────────── --}}
                            <div class="border-bottom pb-4 mb-4">
                                <h5 class="fw-semibold mb-3">
                                    <span class="badge bg-primary rounded-circle me-2"
                                          style="width:28px;height:28px;line-height:28px;font-size:13px;">
                                        2
                                    </span>
                                    Financial Information
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="income_range">
                                        Monthly Income Range <span class="text-danger">*</span>
                                    </label>
                                    <select id="income_range"
                                            name="income_range"
                                            class="form-select {{ $errors->has('income_range') ? 'is-invalid' : '' }}"
                                            required>
                                        <option value="">— Select your income range —</option>
                                        @foreach([
                                            'Below ₦50,000'          => 'Below ₦50,000',
                                            '₦50,000 – ₦100,000'     => '₦50,000 – ₦100,000',
                                            '₦100,000 – ₦200,000'    => '₦100,000 – ₦200,000',
                                            '₦200,000 – ₦500,000'    => '₦200,000 – ₦500,000',
                                            '₦500,000 – ₦1,000,000'  => '₦500,000 – ₦1,000,000',
                                            'Above ₦1,000,000'        => 'Above ₦1,000,000',
                                        ] as $val => $label)
                                            <option value="{{ $val }}"
                                                    {{ old('income_range') === $val ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('income_range')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- ── TENANCY DETAILS ─────────────────────── --}}
                            <div class="border-bottom pb-4 mb-4">
                                <h5 class="fw-semibold mb-3">
                                    <span class="badge bg-primary rounded-circle me-2"
                                          style="width:28px;height:28px;line-height:28px;font-size:13px;">
                                        3
                                    </span>
                                    Tenancy Details
                                </h5>

                                <div class="row g-3">
                                    {{-- Number of Occupants --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold" for="num_occupants">
                                            No. of Occupants <span class="text-danger">*</span>
                                        </label>
                                        <input type="number"
                                               id="num_occupants"
                                               name="num_occupants"
                                               value="{{ old('num_occupants', 1) }}"
                                               class="form-control {{ $errors->has('num_occupants') ? 'is-invalid' : '' }}"
                                               min="1"
                                               max="{{ $property->max_occupants }}"
                                               required>
                                        <small class="text-muted">
                                            Max: {{ $property->max_occupants }}
                                        </small>
                                        @error('num_occupants')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Preferred Move-in Date --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold" for="preferred_move_in">
                                            Preferred Move-in <span class="text-danger">*</span>
                                        </label>
                                        <input type="date"
                                               id="preferred_move_in"
                                               name="preferred_move_in"
                                               value="{{ old('preferred_move_in', $property->available_from->format('Y-m-d')) }}"
                                               class="form-control {{ $errors->has('preferred_move_in') ? 'is-invalid' : '' }}"
                                               min="{{ $property->available_from->format('Y-m-d') }}"
                                               required>
                                        @error('preferred_move_in')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Has Pets --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Do you have pets? <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-flex gap-3 mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="has_pets"
                                                       id="pets_yes"
                                                       value="1"
                                                       {{ old('has_pets') == '1' ? 'checked' : '' }}
                                                       required>
                                                <label class="form-check-label" for="pets_yes">Yes</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="has_pets"
                                                       id="pets_no"
                                                       value="0"
                                                       {{ old('has_pets', '0') == '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pets_no">No</label>
                                            </div>
                                        </div>
                                        @if($property->pet_policy === 'not_allowed')
                                            <small class="text-danger">
                                                <i class="ri-alert-line me-1"></i>
                                                This property does not allow pets.
                                            </small>
                                        @endif
                                    </div>
                                </div>

                                {{-- Message to Landlord --}}
                                <div class="mt-3">
                                    <label class="form-label fw-semibold" for="message">
                                        Message to Landlord
                                        <span class="text-muted fw-normal small">(optional)</span>
                                    </label>
                                    <textarea id="message"
                                              name="message"
                                              rows="4"
                                              class="form-control"
                                              placeholder="Introduce yourself, explain why you want this property, or ask any questions...">{{ old('message') }}</textarea>
                                </div>
                            </div>

                            {{-- ── SUPPORTING DOCUMENTS ────────────────── --}}
                            <div class="mb-4">
                                <h5 class="fw-semibold mb-3">
                                    <span class="badge bg-primary rounded-circle me-2"
                                          style="width:28px;height:28px;line-height:28px;font-size:13px;">
                                        4
                                    </span>
                                    Supporting Documents
                                    <span class="text-muted fw-normal small">(optional, up to 5 files)</span>
                                </h5>

                                <p class="text-muted small mb-3">
                                    Upload any documents that support your application —
                                    government ID, employment letter, bank statement, utility bill.
                                    Accepted formats: PDF, JPG, PNG. Max 5MB per file.
                                </p>

                                <div id="documentUploader">
                                    {{-- Dynamic document rows added by JS --}}
                                    <div class="document-row row g-2 mb-2 align-items-center">
                                        <div class="col-md-5">
                                            <select name="document_types[]" class="form-select form-select-sm">
                                                <option value="">— Document Type —</option>
                                                <option value="id_card">Government ID Card</option>
                                                <option value="employment_letter">Employment Letter</option>
                                                <option value="bank_statement">Bank Statement</option>
                                                <option value="utility_bill">Utility Bill</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="file"
                                                   name="documents[]"
                                                   class="form-control form-control-sm"
                                                   accept=".pdf,.jpg,.jpeg,.png">
                                        </div>
                                        <div class="col-md-1">
                                            {{-- Remove button (hidden on first row) --}}
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                        class="btn btn-outline-primary btn-sm mt-2"
                                        onclick="addDocumentRow()"
                                        id="addDocBtn">
                                    <i class="ri-add-line me-1"></i> Add Another Document
                                </button>
                            </div>

                            {{-- Submit --}}
                            <div class="d-grid">
                                <button type="submit"
                                        class="btn btn-primary btn-lg"
                                        id="submitBtn">
                                    <i class="ri-send-plane-line me-2"></i>
                                    Submit Application
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            {{-- ============================================================
                 RIGHT — Property Summary
            ============================================================ --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="border-radius: 12px; top: 90px;">
                    <div class="card-body p-4">

                        {{-- Cover photo --}}
                        <div class="rounded overflow-hidden mb-3" style="height: 160px;">
                            <img src="{{ $property->getCoverPhotoUrl() }}"
                                 alt="{{ $property->title }}"
                                 class="w-100 h-100"
                                 style="object-fit: cover;">
                        </div>

                        <h6 class="fw-bold text-dark mb-1">{{ $property->title }}</h6>
                        <p class="text-muted small mb-3">
                            <i class="ri-map-pin-line me-1 text-primary"></i>
                            {{ $property->city }}, {{ $property->state }}
                        </p>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Rent</span>
                            <span class="fw-semibold small">{{ $property->formattedRent() }}</span>
                        </div>

                        @if($property->caution_deposit)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Caution Deposit</span>
                                <span class="fw-semibold small">
                                    ₦{{ number_format($property->caution_deposit, 0) }}
                                </span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Type</span>
                            <span class="fw-semibold small">{{ $property->property_type }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Available From</span>
                            <span class="fw-semibold small">
                                {{ $property->available_from->format('d M Y') }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Pets</span>
                            <span class="fw-semibold small">
                                {{ ucfirst(str_replace('_', ' ', $property->pet_policy)) }}
                            </span>
                        </div>

                        <hr>

                        <div class="alert alert-info p-2 mb-0 small">
                            <i class="ri-information-line me-1"></i>
                            Your application will be reviewed by the landlord.
                            You will be notified of the outcome.
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
/**
 * Show/hide employer name field based on occupation selection.
 */
function toggleEmployer(value) {
    const wrapper = document.getElementById('employerWrapper');
    wrapper.style.display = ['employed', 'self_employed'].includes(value) ? '' : 'none';
}

/**
 * Add another document upload row dynamically.
 * Max 5 rows total.
 */
let docRowCount = 1;

function addDocumentRow() {
    if (docRowCount >= 5) {
        document.getElementById('addDocBtn').disabled = true;
        return;
    }

    docRowCount++;

    const row = document.createElement('div');
    row.className = 'document-row row g-2 mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-5">
            <select name="document_types[]" class="form-select form-select-sm">
                <option value="">— Document Type —</option>
                <option value="id_card">Government ID Card</option>
                <option value="employment_letter">Employment Letter</option>
                <option value="bank_statement">Bank Statement</option>
                <option value="utility_bill">Utility Bill</option>
            </select>
        </div>
        <div class="col-md-6">
            <input type="file"
                   name="documents[]"
                   class="form-control form-control-sm"
                   accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <div class="col-md-1">
            <button type="button"
                    class="btn btn-outline-danger btn-sm"
                    onclick="removeDocRow(this)">
                <i class="ri-delete-bin-line"></i>
            </button>
        </div>
    `;
    document.getElementById('documentUploader').appendChild(row);

    if (docRowCount >= 5) {
        document.getElementById('addDocBtn').disabled = true;
    }
}

function removeDocRow(btn) {
    btn.closest('.document-row').remove();
    docRowCount--;
    document.getElementById('addDocBtn').disabled = false;
}

/**
 * Prevent double submission.
 */
document.getElementById('applicationForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
});
</script>
@endpush