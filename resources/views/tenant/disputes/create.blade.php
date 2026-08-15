{{--
|--------------------------------------------------------------------------
| Tenant — Lodge a Dispute
|--------------------------------------------------------------------------
| File: resources/views/tenant/disputes/create.blade.php
| Route: GET  /tenant/disputes/create → name('tenant.disputes.create')
|        POST /tenant/disputes        → name('tenant.disputes.store')
--}}
@extends('layouts.tenant')

@section('title', 'Lodge a Dispute')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Lodge a Dispute</h2>
            <p class="text">
                Report an issue with your landlord or tenancy for admin review.
            </p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-7">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">

            @if(!$activeLease)
                <div class="alert alert-warning p-3">
                    <i class="ri-information-line me-2"></i>
                    You need an active lease to lodge a dispute.
                    <a href="{{ route('properties.index') }}" class="alert-link">
                        Browse properties
                    </a>
                </div>
            @else

                @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        @foreach($errors->all() as $error)
                            <p class="mb-0 fz14">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Lease context --}}
                <div class="d-flex align-items-center gap-3 p-3 bdrs8 mb25"
                     style="background:#f8f9fa;border:1px solid #e9ecef;">
                    <div class="rounded overflow-hidden flex-shrink-0"
                         style="width:56px;height:56px;">
                        <img src="{{ $activeLease->property->getCoverPhotoUrl() }}"
                             class="w-100 h-100" style="object-fit:cover;" alt="">
                    </div>
                    <div>
                        <p class="fw600 dark-color fz14 mb0">
                            {{ $activeLease->property->title }}
                        </p>
                        <p class="text fz13 mb0">
                            Landlord: {{ $activeLease->landlord->name }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('tenant.disputes.store') }}">
                    @csrf

                    <div class="mb20">
                        <label class="heading-color ff-heading fw600 mb10">
                            Dispute Subject <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               class="form-control {{ $errors->has('subject') ? 'is-invalid' : '' }}"
                               placeholder="e.g. Landlord refusing to fix water damage"
                               required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb20">
                        <label class="heading-color ff-heading fw600 mb10">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category"
                                class="form-select {{ $errors->has('category') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select category —</option>
                            @foreach([
                                'maintenance'     => 'Maintenance / Repairs',
                                'payment'         => 'Payment / Rent Dispute',
                                'harassment'      => 'Harassment or Misconduct',
                                'lease_violation' => 'Lease Violation',
                                'deposit'         => 'Security Deposit Issue',
                                'eviction'        => 'Illegal Eviction Threat',
                                'other'           => 'Other',
                            ] as $val => $label)
                                <option value="{{ $val }}"
                                        {{ old('category') === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb20">
                        <label class="heading-color ff-heading fw600 mb10">
                            Priority <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $val => $label)
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="priority"
                                           id="priority_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('priority', 'medium') === $val ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium"
                                           for="priority_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb25">
                        <label class="heading-color ff-heading fw600 mb10">
                            Full Description <span class="text-danger">*</span>
                        </label>
                        <textarea name="description"
                                  rows="6"
                                  class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                                  placeholder="Describe the issue in detail — what happened, when it started, what you've already tried, and what outcome you're seeking..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="text fz12 mt-1 mb-0">
                            Minimum 30 characters. The more detail you provide, the faster
                            the admin team can investigate.
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="ud-btn btn-thm">
                            Submit Dispute <i class="fal fa-arrow-right-long"></i>
                        </button>
                        <a href="{{ route('tenant.dashboard') }}"
                           class="ud-btn btn-white2">
                            Cancel
                        </a>
                    </div>

                </form>
            @endif

        </div>
    </div>

    {{-- Right: info panel --}}
    <div class="col-xl-5">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30"
             style="border-left:4px solid #e56a00;">
            <h5 class="fw600 dark-color mb15">
                <i class="ri-information-line me-2 text-thm"></i>
                How Disputes Work
            </h5>
            <ul class="text fz14 mb0" style="padding-left:1.2rem;line-height:2;">
                <li>Your dispute is reviewed by the Hutah admin team</li>
                <li>Both you and your landlord are notified</li>
                <li>The admin investigates and may contact both parties</li>
                <li>A resolution is posted and you are notified</li>
                <li>All disputes are confidential</li>
            </ul>
        </div>

        {{-- My disputes list --}}
        @if($myDisputes->isNotEmpty())
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
                <h5 class="fw600 dark-color mb20">My Previous Disputes</h5>
                @foreach($myDisputes as $dispute)
                    <div class="d-flex align-items-start justify-content-between
                                 py10 {{ !$loop->last ? 'bdrt1' : '' }}">
                        <div>
                            <p class="fw600 dark-color fz13 mb0">
                                {{ Str::limit($dispute->subject, 35) }}
                            </p>
                            <p class="text fz12 mb0">
                                {{ $dispute->created_at->format('d M Y') }}
                            </p>
                        </div>
                        <span class="badge bdrs4 px-2 py-1 fz11
                            @if($dispute->status === 'open') bg-warning text-dark
                            @elseif($dispute->status === 'resolved') bg-success text-white
                            @else bg-secondary text-white @endif">
                            {{ ucfirst($dispute->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection