{{--
|--------------------------------------------------------------------------
| Landlord — Review Application
|--------------------------------------------------------------------------
| Full detail of one application with action buttons.
| Route: GET /landlord/applications/{application}
--}}
@extends('layouts.landlord')

@section('title', 'Review Application')
@section('page_title', 'Review Application')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.applications.index') }}">Applications</a>
    </li>
    <li class="breadcrumb-item active">
        {{ $application->tenant->name }}
    </li>
@endsection

@section('content')

<div class="row g-4">

    {{-- ================================================================
         LEFT — Applicant Details
    ================================================================ --}}
    <div class="col-xl-8">

        {{-- Applicant Info --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Applicant Information</h4>
                <span class="badge bg-{{ $application->statusColor() }}-subtle
                             text-{{ $application->statusColor() }} px-3 py-2 fs-13">
                    {{ ucfirst($application->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Full Name</p>
                        <p class="fw-semibold mb-0">{{ $application->tenant->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Email Address</p>
                        <p class="fw-semibold mb-0">{{ $application->tenant->email }}</p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Phone Number</p>
                        <p class="fw-semibold mb-0">
                            {{ $application->tenant->phone ?? 'Not provided' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Current Address</p>
                        <p class="fw-semibold mb-0">{{ $application->current_address }}</p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Occupation</p>
                        <p class="fw-semibold mb-0">
                            {{ ucfirst(str_replace('_', ' ', $application->occupation)) }}
                            @if($application->employer_name)
                                <br>
                                <small class="text-muted">{{ $application->employer_name }}</small>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Monthly Income</p>
                        <p class="fw-semibold mb-0">{{ $application->income_range }}</p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Number of Occupants</p>
                        <p class="fw-semibold mb-0">{{ $application->num_occupants }} person(s)</p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Has Pets</p>
                        <p class="fw-semibold mb-0">
                            @if($application->has_pets)
                                <span class="text-warning">
                                    <i class="ri-bear-smile-line me-1"></i> Yes
                                </span>
                                @if($application->property->pet_policy === 'not_allowed')
                                    <span class="badge bg-danger-subtle text-danger ms-2">
                                        ⚠ Property does not allow pets
                                    </span>
                                @endif
                            @else
                                <span class="text-success">No</span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Preferred Move-in Date</p>
                        <p class="fw-semibold mb-0">
                            {{ $application->preferred_move_in->format('d F Y') }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Applied On</p>
                        <p class="fw-semibold mb-0">
                            {{ $application->created_at->format('d F Y, g:i A') }}
                        </p>
                    </div>

                    @if($application->message)
                        <div class="col-12">
                            <p class="text-muted small mb-1">Message to Landlord</p>
                            <div class="p-3 bg-light rounded">
                                <p class="mb-0" style="white-space: pre-line;">
                                    {{ $application->message }}
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Supporting Documents --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    Supporting Documents
                    <span class="badge bg-primary-subtle text-primary ms-2">
                        {{ $application->documents->count() }}
                    </span>
                </h4>
            </div>
            <div class="card-body">
                @if($application->documents->isEmpty())
                    <p class="text-muted mb-0">No documents uploaded with this application.</p>
                @else
                    <div class="row g-3">
                        @foreach($application->documents as $doc)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                    {{-- Icon based on file type --}}
                                    <div class="text-danger fs-24">
                                        @if(str_ends_with(strtolower($doc->path), '.pdf'))
                                            <i class="ri-file-pdf-line"></i>
                                        @else
                                            <i class="ri-image-line"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="mb-0 fw-semibold fz13 text-truncate">
                                            {{ $doc->original_name }}
                                        </p>
                                        <p class="mb-0 text-muted fz12">
                                            {{ $doc->typeLabel }}
                                        </p>
                                    </div>
                                    <a href="{{ $doc->url }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm flex-shrink-0">
                                        <i class="ri-download-line"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Landlord Note (if rejected) --}}
        @if($application->landlord_note)
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger-subtle">
                    <h4 class="card-title mb-0 text-danger">
                        <i class="ri-chat-3-line me-2"></i>
                        Your Note
                    </h4>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $application->landlord_note }}</p>
                </div>
            </div>
        @endif

    </div>

    {{-- ================================================================
         RIGHT — Property Summary + Actions
    ================================================================ --}}
    <div class="col-xl-4">

        {{-- Property Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Property</h4>
            </div>
            <div class="card-body">
                <div class="rounded overflow-hidden mb-3" style="height:130px;">
                    <img src="{{ $application->property->getCoverPhotoUrl() }}"
                         alt=""
                         class="w-100 h-100"
                         style="object-fit:cover;">
                </div>
                <p class="fw-semibold text-dark mb-1">
                    {{ $application->property->title }}
                </p>
                <p class="text-muted fz13 mb-2">
                    <i class="ri-map-pin-line me-1"></i>
                    {{ $application->property->city }}, {{ $application->property->state }}
                </p>
                <p class="text-primary fw-semibold mb-0">
                    {{ $application->property->formattedRent() }}
                </p>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        @if(in_array($application->status, ['pending', 'shortlisted']))
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Actions</h4>
                </div>
                <div class="card-body">

                    {{-- APPROVE --}}
                    <div class="mb-3">
                        <p class="fw-semibold mb-2 text-success">
                            <i class="ri-check-circle-line me-1"></i> Approve Application
                        </p>
                        <form method="POST"
                              action="{{ route('landlord.applications.approve', $application) }}"
                              id="approveForm">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold" for="lease_start_date">
                                    Lease Start Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       id="lease_start_date"
                                       name="lease_start_date"
                                       class="form-control form-control-sm {{ $errors->has('lease_start_date') ? 'is-invalid' : '' }}"
                                       value="{{ old('lease_start_date', $application->preferred_move_in->format('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('lease_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    A 1-year lease will be created from this date.
                                </small>
                            </div>
                            <button type="submit"
                                    class="btn btn-success w-100"
                                    onclick="return confirm('Approve this application and create a lease for {{ addslashes($application->tenant->name) }}?\n\nAll other pending applications for this property will be automatically rejected.')">
                                <i class="ri-check-line me-2"></i>
                                Approve & Create Lease
                            </button>
                        </form>
                    </div>

                    <hr>

                    {{-- SHORTLIST (only if pending) --}}
                    @if($application->status === 'pending')
                        <div class="mb-3">
                            <form method="POST"
                                  action="{{ route('landlord.applications.shortlist', $application) }}">
                                @csrf
                                <button type="submit" class="btn btn-info w-100">
                                    <i class="ri-bookmark-line me-2"></i>
                                    Shortlist for Review
                                </button>
                            </form>
                            <small class="text-muted d-block mt-1 text-center">
                                Tenant won't be notified of shortlisting
                            </small>
                        </div>
                    @endif

                    {{-- REJECT --}}
                    <div>
                        <button type="button"
                                class="btn btn-outline-danger w-100"
                                data-bs-toggle="collapse"
                                data-bs-target="#rejectForm">
                            <i class="ri-close-circle-line me-2"></i>
                            Reject Application
                        </button>

                        <div class="collapse mt-2" id="rejectForm">
                            <form method="POST"
                                  action="{{ route('landlord.applications.reject', $application) }}">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small">
                                        Reason (optional — shown to tenant)
                                    </label>
                                    <textarea name="landlord_note"
                                              class="form-control form-control-sm"
                                              rows="3"
                                              placeholder="e.g. We found a more suitable applicant for this property.">{{ old('landlord_note') }}</textarea>
                                </div>
                                <button type="submit"
                                        class="btn btn-danger w-100 btn-sm"
                                        onclick="return confirm('Reject this application?')">
                                    Confirm Rejection
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        @elseif($application->status === 'approved')
            <div class="card mb-4 border-success">
                <div class="card-body text-center py-4">
                    <i class="ri-check-circle-fill text-success fs-36 d-block mb-2"></i>
                    <h5 class="text-success fw-semibold">Application Approved</h5>
                    <p class="text-muted small mb-3">
                        A lease has been created for this tenant.
                    </p>
                    @if($application->lease)
                        <a href="{{ route('landlord.leases.show', $application->lease) }}"
                           class="btn btn-success btn-sm">
                            <i class="ri-file-paper-2-line me-1"></i>
                            View Lease
                        </a>
                    @endif
                </div>
            </div>

        @elseif($application->status === 'rejected')
            <div class="card mb-4 border-danger">
                <div class="card-body text-center py-4">
                    <i class="ri-close-circle-fill text-danger fs-36 d-block mb-2"></i>
                    <h5 class="text-danger fw-semibold">Application Rejected</h5>
                    @if($application->landlord_note)
                        <p class="text-muted small mb-0">{{ $application->landlord_note }}</p>
                    @endif
                </div>
            </div>
        @endif

        {{-- Back button --}}
        <a href="{{ route('landlord.applications.index') }}"
           class="btn btn-outline-secondary w-100">
            <i class="ri-arrow-left-line me-1"></i> Back to Applications
        </a>

    </div>

</div>

@endsection