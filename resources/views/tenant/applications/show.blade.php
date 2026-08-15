{{--
|--------------------------------------------------------------------------
| Tenant — Application Detail
|--------------------------------------------------------------------------
| Shows the full details of a single rental application.
| Route: GET /tenant/applications/{application}
| Controller: ApplicationController@tenantShow
--}}
@extends('layouts.tenant')

@section('title', 'Application — ' . $application->property->title)

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Application Details</h2>
            <p class="text">Your rental application status and details.</p>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- Left — Application Info --}}
    <div class="col-xl-8">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">

            {{-- Status Banner --}}
            @php
                $statusConfig = [
                    'pending'    => ['bg' => '#fff8e1', 'color' => '#f57f17', 'label' => 'Pending Review'],
                    'shortlisted'=> ['bg' => '#e3f2fd', 'color' => '#1565c0', 'label' => 'Shortlisted'],
                    'approved'   => ['bg' => '#e8f5e9', 'color' => '#2e7d32', 'label' => 'Approved'],
                    'rejected'   => ['bg' => '#fce4ec', 'color' => '#c62828', 'label' => 'Rejected'],
                ];
                $sc = $statusConfig[$application->status] ?? $statusConfig['pending'];
            @endphp

            <div class="d-flex align-items-center justify-content-between mb25">
                <h4 class="title fz17 mb0">Application Summary</h4>
                <span class="bdrs20 px-3 py-1 fw600 fz13"
                      style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                    {{ $sc['label'] }}
                </span>
            </div>

            {{-- Property Info --}}
            <div class="row g-3 mb25" style="border-bottom:1px solid #f0f0f0;padding-bottom:20px;">
                <div class="col-md-3">
                    <div class="bdrs8 overflow-hidden" style="height:80px;">
                        <img src="{{ $application->property->getCoverPhotoUrl() }}"
                             class="w-100 h-100" style="object-fit:cover;" alt="">
                    </div>
                </div>
                <div class="col-md-9">
                    <p class="fw600 dark-color fz15 mb5">
                        {{ $application->property->title }}
                    </p>
                    <p class="text fz13 mb5">
                        <i class="flaticon-pin mr5"></i>
                        {{ $application->property->address }},
                        {{ $application->property->city }},
                        {{ $application->property->state }}
                    </p>
                    <p class="fw600 mb0" style="color:#e56a00;">
                        ₦{{ number_format($application->property->rent_amount, 0) }}
                        / {{ str_replace('_', '-', $application->property->rent_frequency) }}
                    </p>
                </div>
            </div>

            {{-- Application Details --}}
            <h5 class="title fz15 mb15">Your Application Details</h5>
            <div class="row g-3 mb20">
                <div class="col-md-6">
                    <p class="text fz13 mb5">Current Address</p>
                    <p class="fw600 dark-color fz14 mb0">{{ $application->current_address }}</p>
                </div>
                <div class="col-md-6">
                    <p class="text fz13 mb5">Occupation</p>
                    <p class="fw600 dark-color fz14 mb0">{{ ucfirst($application->occupation) }}</p>
                </div>
                @if($application->employer_name)
                    <div class="col-md-6">
                        <p class="text fz13 mb5">Employer</p>
                        <p class="fw600 dark-color fz14 mb0">{{ $application->employer_name }}</p>
                    </div>
                @endif
                <div class="col-md-6">
                    <p class="text fz13 mb5">Income Range</p>
                    <p class="fw600 dark-color fz14 mb0">{{ $application->income_range }}</p>
                </div>
                <div class="col-md-6">
                    <p class="text fz13 mb5">Number of Occupants</p>
                    <p class="fw600 dark-color fz14 mb0">{{ $application->num_occupants }}</p>
                </div>
                <div class="col-md-6">
                    <p class="text fz13 mb5">Preferred Move-In</p>
                    <p class="fw600 dark-color fz14 mb0">
                        {{ \Carbon\Carbon::parse($application->preferred_move_in)->format('d F Y') }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="text fz13 mb5">Pets</p>
                    <p class="fw600 dark-color fz14 mb0">
                        {{ $application->has_pets ? 'Yes' : 'No' }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="text fz13 mb5">Submitted On</p>
                    <p class="fw600 dark-color fz14 mb0">
                        {{ $application->created_at->format('d F Y') }}
                    </p>
                </div>
            </div>

            {{-- Landlord Note --}}
            @if($application->landlord_note)
                <div class="p15 bdrs8 mb20"
                     style="background:{{ $application->status === 'rejected' ? '#fce4ec' : '#e8f5e9' }};
                            border-left:4px solid {{ $application->status === 'rejected' ? '#e53935' : '#43a047' }};">
                    <p class="fw600 fz13 mb5">Landlord's Note</p>
                    <p class="fz14 mb0">{{ $application->landlord_note }}</p>
                </div>
            @endif

            {{-- Lease info if approved --}}
            @if($application->status === 'approved' && $application->lease)
                <div class="p15 bdrs8"
                     style="background:#e8f5e9;border:1px solid #a5d6a7;">
                    <p class="fw600 fz13 mb10" style="color:#2e7d32;">
                        ✓ Lease Created
                    </p>
                    <p class="text fz13 mb10">
                        Your application was approved and a lease agreement has been created.
                    </p>
                    <a href="{{ route('tenant.lease.show') }}"
                       class="ud-btn btn-thm bdrs60"
                       style="font-size:12px;padding:6px 16px;">
                        View My Lease
                    </a>
                </div>
            @endif

        </div>
    </div>

    {{-- Right — Property Card + Back --}}
    <div class="col-xl-4">

        {{-- Status Timeline --}}
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
            <h5 class="title fz16 mb20">Application Status</h5>

            @php
                $steps = [
                    ['key' => 'submitted', 'label' => 'Submitted', 'done' => true],
                    ['key' => 'reviewing', 'label' => 'Under Review',
                     'done' => in_array($application->status, ['shortlisted','approved','rejected'])],
                    ['key' => 'shortlisted', 'label' => 'Shortlisted',
                     'done' => in_array($application->status, ['shortlisted','approved'])],
                    ['key' => 'decision', 'label' => $application->status === 'rejected' ? 'Rejected' : 'Approved',
                     'done' => in_array($application->status, ['approved','rejected']),
                     'rejected' => $application->status === 'rejected'],
                ];
            @endphp

            <div class="d-flex flex-column gap-3">
                @foreach($steps as $step)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:28px;height:28px;
                                    background:{{ $step['done'] ? (($step['rejected'] ?? false) ? '#e53935' : '#43a047') : '#e0e0e0' }};
                                    color:#fff;font-size:13px;">
                            @if($step['done'])
                                {{ ($step['rejected'] ?? false) ? '✗' : '✓' }}
                            @else
                                •
                            @endif
                        </div>
                        <p class="mb0 fz14 {{ $step['done'] ? 'fw600 dark-color' : 'text' }}">
                            {{ $step['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Back Button --}}
        <a href="{{ route('tenant.applications.index') }}"
           class="ud-btn btn-white2 bdrs60 w-100">
            ← Back to Applications
        </a>

    </div>
</div>

@endsection