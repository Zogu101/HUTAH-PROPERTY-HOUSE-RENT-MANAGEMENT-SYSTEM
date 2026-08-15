{{--
|--------------------------------------------------------------------------
| Landlord — Maintenance Request Detail
|--------------------------------------------------------------------------
| Route: GET /landlord/maintenance/{maintenanceRequest}
| Controller: MaintenanceController@landlordShow
--}}
@extends('layouts.landlord')

@section('title', 'Maintenance — ' . $maintenanceRequest->title)
@section('page_title', 'Maintenance Request')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.maintenance.index') }}">Maintenance</a>
    </li>
    <li class="breadcrumb-item active">{{ Str::limit($maintenanceRequest->title, 30) }}</li>
@endsection

@section('content')

<div class="row g-4">

    {{-- Left — Request Details --}}
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">{{ $maintenanceRequest->title }}</h4>
                <div class="d-flex gap-2">
                    <span class="badge bg-{{ $maintenanceRequest->priorityColor() }}-subtle
                                 text-{{ $maintenanceRequest->priorityColor() }} px-3 py-2 fs-13">
                        {{ ucfirst($maintenanceRequest->priority) }}
                    </span>
                    <span class="badge bg-{{ $maintenanceRequest->statusColor() }}-subtle
                                 text-{{ $maintenanceRequest->statusColor() }} px-3 py-2 fs-13">
                        {{ ucwords(str_replace('_', ' ', $maintenanceRequest->status)) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Tenant</p>
                        <p class="fw-semibold mb-0">{{ $maintenanceRequest->tenant->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Category</p>
                        <p class="fw-semibold mb-0">{{ ucfirst($maintenanceRequest->category) }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Reported</p>
                        <p class="fw-semibold mb-0">
                            {{ $maintenanceRequest->created_at->format('d M Y, g:i A') }}
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-muted small mb-2">Description</p>
                    <div class="p-3 bg-light rounded">
                        <p class="mb-0" style="white-space:pre-line;">
                            {{ $maintenanceRequest->description }}
                        </p>
                    </div>
                </div>

                {{-- Tenant dispute note --}}
                @if($maintenanceRequest->tenant_dispute_note)
                    <div class="alert alert-danger mb-4 p-3">
                        <strong>⚠ Tenant Dispute:</strong><br>
                        {{ $maintenanceRequest->tenant_dispute_note }}
                    </div>
                @endif

                {{-- Your note --}}
                @if($maintenanceRequest->landlord_note)
                    <div class="mb-4">
                        <p class="text-muted small mb-2">Your Last Note</p>
                        <div class="p-3 border rounded">
                            {{ $maintenanceRequest->landlord_note }}
                        </div>
                    </div>
                @endif

                {{-- Photos --}}
                @if($maintenanceRequest->photos->isNotEmpty())
                    <div>
                        <p class="text-muted small mb-2">Photos</p>
                        <div class="row g-2">
                            @foreach($maintenanceRequest->photos as $photo)
                                <div class="col-4 col-md-3">
                                    <a href="{{ $photo->url }}" target="_blank">
                                        <div class="rounded overflow-hidden" style="height:100px;">
                                            <img src="{{ $photo->url }}"
                                                 alt=""
                                                 class="w-100 h-100"
                                                 style="object-fit:cover;">
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Right — Status Update Actions --}}
    <div class="col-xl-4">

        {{-- Action Card --}}
        @if(!in_array($maintenanceRequest->status, ['closed']))
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Update Status</h4>
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ route('landlord.maintenance.status', $maintenanceRequest) }}">
                    @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">New Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">— Select —</option>
                                @if(in_array($maintenanceRequest->status, ['submitted','disputed']))
                                    <option value="acknowledged">Acknowledged</option>
                                    <option value="in_progress">In Progress</option>
                                @endif
                                @if(in_array($maintenanceRequest->status, ['acknowledged','in_progress','disputed']))
                                    <option value="in_progress">In Progress</option>
                                    <option value="resolved">Mark as Resolved</option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">
                                Note to Tenant
                                <span class="text-muted fw-normal">(optional)</span>
                            </label>
                            <textarea name="landlord_note"
                                      class="form-control"
                                      rows="3"
                                      placeholder="e.g. Plumber scheduled for Thursday at 10am.">{{ $maintenanceRequest->landlord_note }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ri-check-line me-2"></i> Update Status
                        </button>

                    </form>
                </div>
            </div>
        @else
            <div class="card mb-4 border-success">
                <div class="card-body text-center py-4">
                    <i class="ri-check-circle-fill text-success fs-36 d-block mb-2"></i>
                    <h5 class="text-success fw-semibold">Request Closed</h5>
                    <p class="text-muted small mb-0">
                        Tenant confirmed the issue is resolved.
                    </p>
                </div>
            </div>
        @endif

        {{-- Timestamps --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Timeline</h4>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted fz13">Submitted</span>
                    <span class="fz13">{{ $maintenanceRequest->created_at->format('d M Y') }}</span>
                </div>
                @if($maintenanceRequest->resolved_at)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fz13">Resolved</span>
                        <span class="fz13">{{ $maintenanceRequest->resolved_at->format('d M Y') }}</span>
                    </div>
                @endif
                @if($maintenanceRequest->closed_at)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted fz13">Closed</span>
                        <span class="fz13">{{ $maintenanceRequest->closed_at->format('d M Y') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ route('landlord.maintenance.index') }}"
           class="btn btn-outline-secondary w-100">
            <i class="ri-arrow-left-line me-1"></i> Back to Requests
        </a>
    </div>

</div>

@endsection