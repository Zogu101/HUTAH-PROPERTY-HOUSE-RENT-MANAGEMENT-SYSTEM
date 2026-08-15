{{--
|--------------------------------------------------------------------------
| Landlord — Lease Renewal Form
|--------------------------------------------------------------------------
| Route: GET /landlord/leases/{lease}/renew
| Controller: LeaseRenewalController@create
--}}
@extends('layouts.landlord')

@section('title', 'Renew Lease')
@section('page_title', 'Renew Lease')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.leases.index') }}">Leases</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.leases.show', $lease) }}">
            {{ $lease->tenant->name }}
        </a>
    </li>
    <li class="breadcrumb-item active">Renew</li>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ri-refresh-line me-2 text-primary"></i>
                    Renew Lease — {{ $lease->tenant->name }}
                </h4>
            </div>
            <div class="card-body">

                {{-- Current lease summary --}}
                <div class="alert alert-info p-3 mb-4">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <p class="small mb-1 text-muted">Property</p>
                            <p class="fw-semibold mb-0 fz13">
                                {{ Str::limit($lease->property->title, 30) }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="small mb-1 text-muted">Current Rent</p>
                            <p class="fw-semibold mb-0 fz13">
                                ₦{{ number_format($lease->rent_amount, 0) }}
                                / {{ str_replace('_', '-', $lease->rent_frequency) }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="small mb-1 text-muted">Current End Date</p>
                            <p class="fw-semibold mb-0 fz13">
                                {{ $lease->end_date->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('landlord.leases.renew.store', $lease) }}">
                @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="start_date">
                            New Lease Start Date <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date', now()->addDay()->format('Y-m-d')) }}"
                               class="form-control {{ $errors->has('start_date') ? 'is-invalid' : '' }}"
                               min="{{ now()->format('Y-m-d') }}"
                               required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="text-muted small mt-1 mb-0">
                            The new lease will run for 1 year from this date.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="rent_amount">
                            New Rent Amount (₦) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">₦</span>
                            <input type="number"
                                   id="rent_amount"
                                   name="rent_amount"
                                   value="{{ old('rent_amount', $lease->rent_amount) }}"
                                   class="form-control {{ $errors->has('rent_amount') ? 'is-invalid' : '' }}"
                                   min="1000"
                                   step="500"
                                   required>
                            @error('rent_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <p class="text-muted small mt-1 mb-0">
                            Previous rent was ₦{{ number_format($lease->rent_amount, 0) }}.
                            You can keep it the same or adjust it.
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-refresh-line me-2"></i> Confirm Renewal
                        </button>
                        <a href="{{ route('landlord.leases.show', $lease) }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card bg-warning bg-opacity-10 border-0">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">
                    <i class="ri-information-line me-1 text-warning"></i>
                    What happens when you renew
                </h6>
                <ul class="text-muted small mb-0" style="padding-left:1.2rem;">
                    <li class="mb-2">The current lease is marked as <strong>expired</strong></li>
                    <li class="mb-2">A new 1-year lease is created starting from your chosen date</li>
                    <li class="mb-2">The security deposit carries over — no need to pay again</li>
                    <li class="mb-2">A new rent payment record is created for the first period</li>
                    <li>The tenant is notified automatically</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection,