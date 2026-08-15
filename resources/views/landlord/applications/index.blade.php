{{--
|--------------------------------------------------------------------------
| Landlord — All Applications
|--------------------------------------------------------------------------
| Shows all applications across the landlord's properties.
| Filterable by property and status.
| Route: GET /landlord/applications
--}}
@extends('layouts.landlord')

@section('title', 'Applications')
@section('page_title', 'Rental Applications')

@section('breadcrumb')
    <li class="breadcrumb-item active">Applications</li>
@endsection

@section('content')

{{-- Filter Bar --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('landlord.applications.index') }}"
              class="row g-3 align-items-end">

            {{-- Filter by Property --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Filter by Property</label>
                <select name="property_id" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <option value="">All Properties</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}"
                                {{ request('property_id') == $property->id ? 'selected' : '' }}>
                            {{ Str::limit($property->title, 40) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter by Status --}}
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Filter by Status</label>
                <select name="status" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending"     {{ request('status') === 'pending'     ? 'selected' : '' }}>Pending</option>
                    <option value="shortlisted" {{ request('status') === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                    <option value="approved"    {{ request('status') === 'approved'    ? 'selected' : '' }}>Approved</option>
                    <option value="rejected"    {{ request('status') === 'rejected'    ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            {{-- Clear --}}
            @if(request()->hasAny(['property_id', 'status']))
                <div class="col-md-2">
                    <a href="{{ route('landlord.applications.index') }}"
                       class="btn btn-outline-secondary btn-sm w-100">
                        Clear Filters
                    </a>
                </div>
            @endif

            {{-- Summary counts --}}
            <div class="col-md-3 text-end">
                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                    {{ $applications->total() }} total
                </span>
            </div>

        </form>
    </div>
</div>

{{-- Applications Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover table-centered mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th>Applicant</th>
                        <th>Property</th>
                        <th>Occupation</th>
                        <th>Occupants</th>
                        <th>Move-in</th>
                        <th>Applied</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            {{-- Applicant --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    {{-- Avatar initials --}}
                                    <div class="rounded-circle bg-primary d-flex align-items-center
                                                justify-content-center text-white fw-bold flex-shrink-0"
                                         style="width:36px;height:36px;font-size:13px;">
                                        {{ strtoupper(substr($application->tenant->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold text-dark fz13">
                                            {{ $application->tenant->name }}
                                        </p>
                                        <p class="mb-0 text-muted fz12">
                                            {{ $application->tenant->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Property --}}
                            <td>
                                <p class="mb-0 fz13 fw-medium text-dark">
                                    {{ Str::limit($application->property->title, 30) }}
                                </p>
                                <p class="mb-0 text-muted fz12">
                                    {{ $application->property->city }}
                                </p>
                            </td>

                            {{-- Occupation --}}
                            <td class="text-muted fz13">
                                {{ ucfirst(str_replace('_', ' ', $application->occupation)) }}
                                @if($application->employer_name)
                                    <br>
                                    <small class="text-muted">{{ $application->employer_name }}</small>
                                @endif
                            </td>

                            {{-- Occupants --}}
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ $application->num_occupants }}
                                    @if($application->has_pets)
                                        <i class="ri-bear-smile-line ms-1 text-warning" title="Has pets"></i>
                                    @endif
                                </span>
                            </td>

                            {{-- Move-in --}}
                            <td class="text-muted fz12">
                                {{ $application->preferred_move_in->format('d M Y') }}
                            </td>

                            {{-- Applied --}}
                            <td class="text-muted fz12">
                                {{ $application->created_at->diffForHumans() }}
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="badge bg-{{ $application->statusColor() }}-subtle
                                             text-{{ $application->statusColor() }} px-2 py-1 fz12">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('landlord.applications.show', $application) }}"
                                       class="btn btn-primary btn-sm">
                                        Review
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <iconify-icon icon="solar:document-broken"
                                              class="fs-48 text-muted d-block mb-3">
                                </iconify-icon>
                                <h5 class="text-muted">No applications yet</h5>
                                <p class="text-muted mb-0">
                                    Applications will appear here once tenants apply for your properties.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($applications->hasPages())
        <div class="card-footer border-top">
            {{ $applications->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection