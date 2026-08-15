{{--
|--------------------------------------------------------------------------
| Tenant — My Applications
|--------------------------------------------------------------------------
| File: resources/views/tenant/applications/index.blade.php
| Route: GET /tenant/applications
| Uses Homez tenant dashboard UI (ps-widget, statistics_funfact, etc.)
--}}
@extends('layouts.tenant')

@section('title', 'My Applications')

@section('content')

{{-- ================================================================
     PAGE TITLE
================================================================ --}}
<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>My Applications</h2>
            <p class="text">
                Track all your property applications and their current status.
            </p>
        </div>
    </div>
</div>

{{-- ================================================================
     STAT CARDS
================================================================ --}}
<div class="row">

    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Total</div>
                <div class="title">{{ $stats['total'] }}</div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-document"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Pending</div>
                <div class="title" style="color:#f39c12;">
                    {{ $stats['pending'] }}
                </div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-time"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Approved</div>
                <div class="title" style="color:#27ae60;">
                    {{ $stats['approved'] }}
                </div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-check"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Rejected</div>
                <div class="title" style="color:#e74c3c;">
                    {{ $stats['rejected'] }}
                </div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-close"></i>
            </div>
        </div>
    </div>

</div>

{{-- ================================================================
     FILTER BAR
================================================================ --}}
<div class="row mb20">
    <div class="col-12">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p20">
            <form method="GET"
                  action="{{ route('tenant.applications.index') }}"
                  class="d-flex align-items-center gap-3 flex-wrap">

                {{-- Status filter --}}
                <div class="d-flex align-items-center gap-2">
                    <label class="text fz14 mb0">Status:</label>
                    <select name="status"
                            class="form-select form-select-sm"
                            style="width:140px;"
                            onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach(['pending' => 'Pending', 'shortlisted' => 'Shortlisted', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                            <option value="{{ $val }}"
                                    {{ request('status') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(request('status'))
                    <a href="{{ route('tenant.applications.index') }}"
                       class="text-thm fz13">
                        <i class="ri-close-line me-1"></i>Clear
                    </a>
                @endif

                {{-- Browse properties CTA on right --}}
                <div class="ms-auto">
                    <a href="{{ route('properties.index') }}"
                       class="ud-btn btn-thm2 bdrs60 btn-sm">
                        <i class="flaticon-search-1 mr5"></i>
                        Browse Properties
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================================================================
     APPLICATIONS LIST
================================================================ --}}
<div class="row">
    <div class="col-12">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb20 bdrs8">
                    <i class="ri-check-circle-line me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($applications as $application)

                <div class="application-item bdrs12 p20 mb20"
                     style="border:1px solid #f0f0f0;transition:box-shadow 0.2s;"
                     onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,0.08)'"
                     onmouseout="this.style.boxShadow='none'">

                    <div class="row align-items-center">

                        {{-- Property photo --}}
                        <div class="col-auto">
                            <div class="rounded overflow-hidden flex-shrink-0"
                                 style="width:80px;height:70px;">
                                <img src="{{ $application->property->getCoverPhotoUrl() }}"
                                     alt="{{ $application->property->title }}"
                                     class="w-100 h-100"
                                     style="object-fit:cover;">
                            </div>
                        </div>

                        {{-- Property info --}}
                        <div class="col">
                            <div class="d-flex align-items-start
                                        justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="fw600 dark-color fz15 mb5">
                                        {{ Str::limit($application->property->title, 50) }}
                                    </h5>
                                    <p class="text fz13 mb5">
                                        <i class="flaticon-pin mr5"></i>
                                        {{ $application->property->city }},
                                        {{ $application->property->state }}
                                        &nbsp;&middot;&nbsp;
                                        {{ $application->property->property_type }}
                                        &nbsp;&middot;&nbsp;
                                        {{ $application->property->formattedRent() }}
                                    </p>
                                    <p class="text fz12 mb0">
                                        Applied {{ $application->created_at->diffForHumans() }}
                                        &nbsp;&middot;&nbsp;
                                        Move-in: {{ $application->preferred_move_in->format('d M Y') }}
                                    </p>
                                </div>

                                {{-- Status badge --}}
                                @php
                                    $statusConfig = [
                                        'pending'     => ['bg' => '#fff3cd', 'color' => '#856404', 'label' => '⏳ Pending Review'],
                                        'shortlisted' => ['bg' => '#cff4fc', 'color' => '#055160', 'label' => '📋 Shortlisted'],
                                        'approved'    => ['bg' => '#d1e7dd', 'color' => '#0f5132', 'label' => '✅ Approved'],
                                        'rejected'    => ['bg' => '#f8d7da', 'color' => '#842029', 'label' => '❌ Rejected'],
                                    ];
                                    $sc = $statusConfig[$application->status] ?? ['bg' => '#e2e3e5', 'color' => '#383d41', 'label' => ucfirst($application->status)];
                                @endphp
                                <span class="bdrs20 px-3 py-1 fz13 fw600 flex-shrink-0"
                                      style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                                    {{ $sc['label'] }}
                                </span>
                            </div>

                            {{-- Rejected note --}}
                            @if($application->status === 'rejected' && $application->landlord_note)
                                <div class="mt10 p10 bdrs8 fz13"
                                     style="background:#fff5f5;border:1px solid #ffc9c9;
                                            color:#c92a2a;">
                                    <i class="ri-chat-3-line me-1"></i>
                                    <strong>Landlord note:</strong>
                                    {{ $application->landlord_note }}
                                </div>
                            @endif

                            {{-- Approved → view lease --}}
                            @if($application->status === 'approved' && $application->lease)
                                <div class="mt10 p10 bdrs8 fz13 d-flex align-items-center gap-2"
                                     style="background:#d1fae5;border:1px solid #6ee7b7;
                                            color:#065f46;">
                                    <i class="flaticon-contract"></i>
                                    <span>Your lease has been created!</span>
                                    <a href="{{ route('tenant.lease.show') }}"
                                       class="fw600 text-decoration-underline ms-2"
                                       style="color:#065f46;">
                                        View Lease →
                                    </a>
                                </div>
                            @endif

                            {{-- Action buttons --}}
                            <div class="d-flex gap-2 mt15">
                                <a href="{{ route('tenant.applications.show', $application) }}"
                                   class="ud-btn btn-thm2 bdrs60 btn-sm">
                                    View Details
                                </a>
                                <a href="{{ route('properties.show', $application->property) }}"
                                   class="ud-btn btn-white2 bdrs60 btn-sm">
                                    View Property
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            @empty
                {{-- Empty state --}}
                <div class="text-center py-5">
                    <i class="flaticon-document fz50 d-block mb20"
                       style="color:#ccc;"></i>
                    <h4 class="fw600 dark-color mb10">No applications yet</h4>
                    <p class="text mb25 fz15">
                        You haven't applied for any properties yet.
                        Browse our listings and find your perfect home.
                    </p>
                    <a href="{{ route('properties.index') }}"
                       class="ud-btn btn-thm bdrs60">
                        Browse Properties
                        <i class="fal fa-arrow-right-long"></i>
                    </a>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if($applications->hasPages())
                <div class="mt20 d-flex justify-content-center">
                    {{ $applications->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection