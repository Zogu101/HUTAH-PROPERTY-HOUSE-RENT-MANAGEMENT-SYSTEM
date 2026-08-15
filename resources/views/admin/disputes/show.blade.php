{{-- FILE: resources/views/admin/disputes/show.blade.php --}}
@extends('layouts.admin')
@section('title','Dispute Review')
@section('page_title','Dispute Review')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.disputes.index') }}">Disputes</a></li>
    <li class="breadcrumb-item active">Review</li>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">{{ $dispute->title }}</h4>
                <span class="badge bg-{{ $dispute->statusColor() }}-subtle
                             text-{{ $dispute->statusColor() }} px-3 py-2 fs-13">
                    {{ ucfirst(str_replace('_',' ',$dispute->status)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Raised By</p>
                        <p class="fw-semibold mb-0">{{ $dispute->raisedBy->name }}</p>
                        <p class="text-muted fz12 mb-0">{{ $dispute->raisedBy->email }}</p>
                        <span class="badge bg-light text-dark border fz11">
                            {{ ucfirst($dispute->raisedBy->role) }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Against</p>
                        <p class="fw-semibold mb-0">{{ $dispute->against->name }}</p>
                        <p class="text-muted fz12 mb-0">{{ $dispute->against->email }}</p>
                        <span class="badge bg-light text-dark border fz11">
                            {{ ucfirst($dispute->against->role) }}
                        </span>
                    </div>
                </div>
                @if($dispute->lease?->property)
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Property Involved</p>
                        <p class="fw-semibold mb-0">{{ $dispute->lease->property->title }}</p>
                        <p class="text-muted fz13 mb-0">
                            {{ $dispute->lease->property->city }}, {{ $dispute->lease->property->state }}
                        </p>
                    </div>
                @endif
                <div class="mb-4">
                    <p class="text-muted small mb-2">Complaint Description</p>
                    <div class="p-3 bg-light rounded">
                        <p class="mb-0" style="white-space:pre-line;">{{ $dispute->description }}</p>
                    </div>
                </div>
                @if($dispute->respondent_reply)
                    <div class="mb-4">
                        <p class="text-muted small mb-2">Respondent's Reply ({{ $dispute->against->name }})</p>
                        <div class="p-3 border rounded">
                            <p class="mb-0" style="white-space:pre-line;">{{ $dispute->respondent_reply }}</p>
                        </div>
                    </div>
                @endif
                @if($dispute->resolution)
                    <div class="mb-4">
                        <p class="text-muted small mb-2">Admin Resolution</p>
                        <div class="p-3 bg-success bg-opacity-10 rounded border-start border-success border-3">
                            <p class="mb-0">{{ $dispute->resolution }}</p>
                            <p class="text-muted fz12 mt-2 mb-0">
                                Resolved by {{ $dispute->resolvedBy?->name }}
                                on {{ $dispute->resolved_at?->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        @if(!in_array($dispute->status, ['resolved','closed']))
            <div class="card mb-4">
                <div class="card-header"><h4 class="card-title mb-0">Admin Actions</h4></div>
                <div class="card-body">
                    @if($dispute->status === 'open')
                        <form method="POST" action="{{ route('admin.disputes.review', $dispute) }}" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="ri-eye-line me-2"></i> Mark as Under Review
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.disputes.resolve', $dispute) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">
                                Resolution Decision <span class="text-danger">*</span>
                            </label>
                            <textarea name="resolution" class="form-control {{ $errors->has('resolution') ? 'is-invalid' : '' }}"
                                      rows="5"
                                      placeholder="Enter your decision and reasoning...">{{ old('resolution') }}</textarea>
                            @error('resolution')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="ri-check-line me-2"></i> Resolve Dispute
                        </button>
                    </form>
                </div>
            </div>
        @elseif($dispute->status === 'resolved')
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.disputes.close', $dispute) }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary w-100">
                            Close Dispute
                        </button>
                    </form>
                </div>
            </div>
        @endif
        <a href="{{ route('admin.disputes.index') }}" class="btn btn-outline-secondary w-100">
            ← Back to Disputes
        </a>
    </div>
</div>
@endsection