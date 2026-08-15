{{--
|--------------------------------------------------------------------------
| Tenant — Maintenance Request Detail
|--------------------------------------------------------------------------
| Route: GET /tenant/maintenance/{maintenanceRequest}
--}}
@extends('layouts.tenant')
@section('title', 'Maintenance — ' . $maintenanceRequest->title)
@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>{{ $maintenanceRequest->title }}</h2>
            <p class="text">Maintenance request details and status updates.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">

            {{-- Status + Priority --}}
            <div class="d-flex gap-2 mb25">
                @php
                    $pc = ['low'=>['bg'=>'#e8f5e9','c'=>'#2e7d32'],'medium'=>['bg'=>'#e3f2fd','c'=>'#1565c0'],'high'=>['bg'=>'#fff3e0','c'=>'#e65100'],'emergency'=>['bg'=>'#fce4ec','c'=>'#c62828']];
                    $sc = ['submitted'=>['bg'=>'#eceff1','c'=>'#546e7a'],'acknowledged'=>['bg'=>'#e3f2fd','c'=>'#1565c0'],'in_progress'=>['bg'=>'#f3e5f5','c'=>'#6a1b9a'],'resolved'=>['bg'=>'#fff8e1','c'=>'#f57f17'],'closed'=>['bg'=>'#e8f5e9','c'=>'#2e7d32'],'disputed'=>['bg'=>'#fce4ec','c'=>'#c62828']];
                    $p = $pc[$maintenanceRequest->priority] ?? ['bg'=>'#eee','c'=>'#666'];
                    $s = $sc[$maintenanceRequest->status] ?? ['bg'=>'#eee','c'=>'#666'];
                @endphp
                <span class="bdrs20 px-3 py-1 fz13 fw600"
                      style="background:{{ $p['bg'] }};color:{{ $p['c'] }};">
                    {{ ucfirst($maintenanceRequest->priority) }} Priority
                </span>
                <span class="bdrs20 px-3 py-1 fz13 fw600"
                      style="background:{{ $s['bg'] }};color:{{ $s['c'] }};">
                    {{ ucwords(str_replace('_', ' ', $maintenanceRequest->status)) }}
                </span>
            </div>

            {{-- Details --}}
            <div class="row g-3 mb20">
                <div class="col-md-4">
                    <p class="text fz13 mb5">Category</p>
                    <p class="fw600 dark-color mb0">{{ ucfirst($maintenanceRequest->category) }}</p>
                </div>
                <div class="col-md-4">
                    <p class="text fz13 mb5">Reported On</p>
                    <p class="fw600 dark-color mb0">
                        {{ $maintenanceRequest->created_at->format('d M Y') }}
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="text fz13 mb5">Property</p>
                    <p class="fw600 dark-color mb0">
                        {{ Str::limit($maintenanceRequest->property->title, 25) }}
                    </p>
                </div>
            </div>

            {{-- Description --}}
            <div class="mb20">
                <p class="text fz13 mb10">Your Description</p>
                <div class="p15 bdrs8" style="background:#f9f9f9;">
                    <p class="mb0" style="white-space:pre-line;font-size:14px;">
                        {{ $maintenanceRequest->description }}
                    </p>
                </div>
            </div>

            {{-- Landlord Note --}}
            @if($maintenanceRequest->landlord_note)
                <div class="mb20">
                    <p class="text fz13 mb10">Landlord's Update</p>
                    <div class="p15 bdrs8" style="background:#e8f5e9;border-left:4px solid #4caf50;">
                        <p class="mb0 fz14">{{ $maintenanceRequest->landlord_note }}</p>
                    </div>
                </div>
            @endif

            {{-- Photos --}}
            @if($maintenanceRequest->photos->isNotEmpty())
                <div>
                    <p class="text fz13 mb10">Photos You Uploaded</p>
                    <div class="row g-2">
                        @foreach($maintenanceRequest->photos as $photo)
                            <div class="col-4 col-md-3">
                                <a href="{{ $photo->url }}" target="_blank">
                                    <div class="bdrs8 overflow-hidden" style="height:90px;">
                                        <img src="{{ $photo->url }}"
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

    {{-- Actions --}}
    <div class="col-xl-4">

        {{-- Confirm Resolved --}}
        @if($maintenanceRequest->status === 'resolved')
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
                <h5 class="title fz16 mb15">Confirm Resolution</h5>
                <p class="text fz13 mb20">
                    Your landlord marked this as resolved. Is the issue fixed?
                </p>
                <form method="POST"
                      action="{{ route('tenant.maintenance.close', $maintenanceRequest) }}"
                      class="mb10">
                    @csrf
                    <button type="submit"
                            class="ud-btn btn-thm bdrs60 w-100 mb10"
                            onclick="return confirm('Confirm the issue is fixed and close this request?')">
                        ✓ Yes, Issue is Fixed
                    </button>
                </form>

                {{-- Dispute --}}
                <button type="button"
                        class="ud-btn btn-white2 bdrs60 w-100"
                        data-bs-toggle="collapse"
                        data-bs-target="#disputeForm">
                    ✗ Issue is NOT Fixed
                </button>

                <div class="collapse mt15" id="disputeForm">
                    <form method="POST"
                          action="{{ route('tenant.maintenance.dispute', $maintenanceRequest) }}">
                        @csrf
                        <textarea name="tenant_dispute_note"
                                  class="form-control mb10"
                                  rows="3"
                                  placeholder="Explain what is still not fixed..."
                                  required></textarea>
                        <button type="submit" class="ud-btn btn-danger2 bdrs60 w-100">
                            Submit Dispute
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Timeline --}}
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
            <h5 class="title fz16 mb15">Timeline</h5>
            <div class="d-flex justify-content-between mb10">
                <span class="text fz13">Submitted</span>
                <span class="fz13">{{ $maintenanceRequest->created_at->format('d M Y') }}</span>
            </div>
            @if($maintenanceRequest->resolved_at)
                <div class="d-flex justify-content-between mb10">
                    <span class="text fz13">Resolved</span>
                    <span class="fz13">{{ $maintenanceRequest->resolved_at->format('d M Y') }}</span>
                </div>
            @endif
            @if($maintenanceRequest->closed_at)
                <div class="d-flex justify-content-between">
                    <span class="text fz13">Closed</span>
                    <span class="fz13">{{ $maintenanceRequest->closed_at->format('d M Y') }}</span>
                </div>
            @endif
        </div>

        <a href="{{ route('tenant.maintenance.index') }}"
           class="ud-btn btn-white2 bdrs60 w-100">
            ← Back to Requests
        </a>
    </div>
</div>

@endsection