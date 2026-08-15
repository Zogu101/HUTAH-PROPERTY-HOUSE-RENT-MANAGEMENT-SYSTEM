{{--
|--------------------------------------------------------------------------
| Landlord — Disputes
|--------------------------------------------------------------------------
| File: resources/views/landlord/disputes/index.blade.php
| Shows disputes filed against the landlord AND allows landlord to
| file a dispute against a tenant.
| Route: GET  /landlord/disputes → name('landlord.disputes.index')
|        POST /landlord/disputes → name('landlord.disputes.store')
--}}
@extends('layouts.landlord')

@section('title', 'Disputes')
@section('page_title', 'Disputes')

@section('breadcrumb')
    <li class="breadcrumb-item active">Disputes</li>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- LEFT — File a new dispute --}}
    <div class="col-xl-5">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-alert-line me-2 text-warning"></i>
                    Lodge a Dispute Against a Tenant
                </h4>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        @foreach($errors->all() as $error)
                            <p class="mb-0 small">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if($activeLeases->isEmpty())
                    <div class="alert alert-info mb-0">
                        <i class="ri-information-line me-2"></i>
                        You have no active leases to raise a dispute against.
                    </div>
                @else

                    <form method="POST" action="{{ route('landlord.disputes.store') }}">
                        @csrf

                        {{-- Select tenant/lease --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Select Tenant / Property <span class="text-danger">*</span>
                            </label>
                            <select name="lease_id"
                                    class="form-select {{ $errors->has('lease_id') ? 'is-invalid' : '' }}"
                                    required>
                                <option value="">— Select —</option>
                                @foreach($activeLeases as $lease)
                                    <option value="{{ $lease->id }}"
                                            {{ old('lease_id') == $lease->id ? 'selected' : '' }}>
                                        {{ $lease->property->title }}
                                        — {{ $lease->tenant->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lease_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Subject <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="subject"
                                   value="{{ old('subject') }}"
                                   class="form-control {{ $errors->has('subject') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. Tenant causing property damage"
                                   required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category" class="form-select">
                                <option value="">— Select —</option>
                                @foreach([
                                    'property_damage'  => 'Property Damage',
                                    'non_payment'      => 'Non-Payment of Rent',
                                    'noise_nuisance'   => 'Noise / Nuisance',
                                    'lease_violation'  => 'Lease Violation',
                                    'unauthorized_use' => 'Unauthorized Use',
                                    'other'            => 'Other',
                                ] as $val => $label)
                                    <option value="{{ $val }}"
                                            {{ old('category') === $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Priority</label>
                            <div class="d-flex gap-3 flex-wrap">
                                @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $val => $label)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="priority"
                                               id="lp_{{ $val }}"
                                               value="{{ $val }}"
                                               {{ old('priority', 'medium') === $val ? 'checked' : '' }}>
                                        <label class="form-check-label" for="lp_{{ $val }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description"
                                      rows="5"
                                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                                      placeholder="Describe the issue in detail..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-semibold">
                            <i class="ri-send-plane-line me-2"></i>
                            Submit Dispute to Admin
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>

    {{-- RIGHT — Disputes list --}}
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="card-title mb-0">
                    <i class="ri-file-list-3-line me-2 text-primary"></i>
                    All Disputes
                </h4>
                <span class="badge bg-primary-subtle text-primary fz13">
                    {{ $disputes->total() }} total
                </span>
            </div>
            <div class="card-body p-0">

                @if($disputes->isEmpty())
                    <div class="text-center py-5">
                        <i class="ri-shield-check-line text-muted"
                           style="font-size:48px;"></i>
                        <h5 class="text-muted mt-3">No disputes yet</h5>
                        <p class="text-muted small">
                            Any disputes filed by you or your tenants will appear here.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fw-semibold fz13 ps-3">Subject</th>
                                    <th class="fw-semibold fz13">Filed By</th>
                                    <th class="fw-semibold fz13">Status</th>
                                    <th class="fw-semibold fz13">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($disputes as $dispute)
                                    <tr>
                                        <td class="ps-3">
                                            <p class="fw-semibold dark-color fz13 mb-0">
                                                {{ Str::limit($dispute->subject, 40) }}
                                            </p>
                                            <p class="text-muted fz12 mb-0">
                                                {{ $dispute->lease->property->title ?? '—' }}
                                            </p>
                                        </td>
                                        <td class="fz13">
                                            {{ $dispute->raisedBy->name }}
                                            <span class="badge fz11 ms-1
                                                {{ $dispute->raised_by_id === auth()->id()
                                                    ? 'bg-info-subtle text-info'
                                                    : 'bg-warning-subtle text-warning' }}">
                                                {{ $dispute->raised_by_id === auth()->id() ? 'You' : 'Tenant' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bdrs20 px-2 py-1 fz11
                                                @if($dispute->status === 'open') bg-warning-subtle text-warning
                                                @elseif($dispute->status === 'resolved') bg-success-subtle text-success
                                                @elseif($dispute->status === 'under_review') bg-info-subtle text-info
                                                @else bg-secondary-subtle text-secondary @endif">
                                                {{ ucwords(str_replace('_', ' ', $dispute->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-muted fz12">
                                            {{ $dispute->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($disputes->hasPages())
                        <div class="p-3">
                            {{ $disputes->links() }}
                        </div>
                    @endif
                @endif

            </div>
        </div>
    </div>

</div>

@endsection