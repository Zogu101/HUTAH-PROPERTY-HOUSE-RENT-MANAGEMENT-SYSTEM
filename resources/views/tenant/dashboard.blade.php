{{--
|--------------------------------------------------------------------------
| Tenant Dashboard
|--------------------------------------------------------------------------
| Uses the Homez dashboard template structure.
| Data is passed from TenantDashboardController.
| All values use ?? fallbacks so the page never crashes on empty data.
--}}
@extends('layouts.tenant')

@section('title', 'My Dashboard')

@section('content')

{{-- ================================================================
     PAGE TITLE ROW
================================================================ --}}
<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            {{-- Greet tenant by first name --}}
            <h2>Howdy, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
            <p class="text">
                @if($stats['has_active_lease'])
                    You have an active lease. Here's your overview.
                @else
                    Welcome to your dashboard. Start by browsing available properties.
                @endif
            </p>
        </div>
    </div>
</div>

{{-- ================================================================
     ROW 1 — STAT CARDS
     Uses the template's statistics_funfact style.
     Each card has a detail block (text label + big number) and an icon.
================================================================ --}}
<div class="row">

    {{-- Applications Submitted --}}
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Total Applications</div>
                <div class="title">{{ $stats['total_applications'] }}</div>
                @if($stats['pending_applications'] > 0)
                    <div class="text fz13 text-warning">
                        {{ $stats['pending_applications'] }} pending
                    </div>
                @endif
            </div>
            <div class="icon text-center">
                <i class="flaticon-document"></i>
            </div>
        </div>
    </div>

    {{-- Active Lease Status --}}
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Lease Status</div>
                <div class="title" style="font-size: 22px;">
                    @if($stats['has_active_lease'])
                        <span class="text-success">Active</span>
                    @else
                        <span class="text-muted">None</span>
                    @endif
                </div>
                @if($activeLease)
                    <div class="text fz13">
                        Ends {{ $activeLease->end_date->format('M Y') }}
                    </div>
                @endif
            </div>
            <div class="icon text-center">
                <i class="flaticon-contract"></i>
            </div>
        </div>
    </div>

    {{-- Next Payment Due --}}
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Next Payment</div>
                @if($nextPayment)
                    <div class="title" style="font-size: 20px;">
                        ₦{{ number_format($nextPayment->amount_due, 0) }}
                    </div>
                    <div class="text fz13 {{ $nextPayment->status === 'overdue' ? 'text-danger' : 'text-warning' }}">
                        Due {{ $nextPayment->due_date->format('d M Y') }}
                        @if($nextPayment->status === 'overdue')
                            (Overdue)
                        @endif
                    </div>
                @else
                    <div class="title" style="font-size: 22px; color: #4caf50;">
                        Clear
                    </div>
                    <div class="text fz13">No payments due</div>
                @endif
            </div>
            <div class="icon text-center">
                <i class="flaticon-protection"></i>
            </div>
        </div>
    </div>

    {{-- Open Maintenance Requests --}}
    <div class="col-sm-6 col-xxl-3">
        <div class="d-flex justify-content-between statistics_funfact">
            <div class="details">
                <div class="text fz15">Maintenance</div>
                <div class="title">{{ $stats['open_maintenance'] }}</div>
                <div class="text fz13">Open request(s)</div>
            </div>
            <div class="icon text-center">
                <i class="flaticon-repair"></i>
            </div>
        </div>
    </div>

</div>
{{-- END STAT CARDS --}}


{{-- ================================================================
     ROW 2 — ACTIVE LEASE CARD + NEXT PAYMENT CARD
================================================================ --}}
@if($activeLease)
<div class="row">

    {{-- Active Lease Summary --}}
    <div class="col-xl-8">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
            <h4 class="title fz17 mb25">
                <i class="flaticon-home mr10 text-thm"></i>
                My Active Lease
            </h4>

            <div class="row">
                {{-- Property Photo --}}
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="rounded overflow-hidden" style="height: 140px;">
                        <img src="{{ $activeLease->property->getCoverPhotoUrl() }}"
                             alt="{{ $activeLease->property->title }}"
                             class="w-100 h-100"
                             style="object-fit: cover;">
                    </div>
                </div>

                {{-- Lease Details --}}
                <div class="col-md-8">
                    <h5 class="fw600 dark-color mb5">
                        {{ $activeLease->property->title }}
                    </h5>
                    <p class="text fz14 mb15">
                        <i class="flaticon-pin mr5"></i>
                        {{ $activeLease->property->city }},
                        {{ $activeLease->property->state }}
                    </p>

                    <div class="row g-3">
                        <div class="col-6">
                            <p class="text fz13 mb0">Monthly Rent</p>
                            <p class="fw600 dark-color mb0">
                                ₦{{ number_format($activeLease->rent_amount, 0) }}
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="text fz13 mb0">Frequency</p>
                            <p class="fw600 dark-color mb0">
                                {{ ucfirst(str_replace('_', '-', $activeLease->rent_frequency)) }}
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="text fz13 mb0">Lease Start</p>
                            <p class="fw600 dark-color mb0">
                                {{ $activeLease->start_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="text fz13 mb0">Lease End</p>
                            <p class="fw600 dark-color mb0
                                {{ $activeLease->isExpiringSoon(60) ? 'text-warning' : '' }}">
                                {{ $activeLease->end_date->format('d M Y') }}
                                @if($activeLease->isExpiringSoon(60))
                                    <small class="text-warning">
                                        ({{ $activeLease->daysUntilExpiry() }} days left)
                                    </small>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt15">
                        <p class="text fz13 mb5">Landlord</p>
                        <p class="fw600 dark-color mb0">
                            {{ $activeLease->landlord->name }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Lease actions --}}
            <div class="d-flex gap-2 mt20 pt20" style="border-top: 1px solid #f0f0f0;">
                <a href="{{ route('tenant.lease.show') }}" class="ud-btn btn-thm2 bdrs60 btn-sm">
                    View Full Lease <i class="fal fa-arrow-right-long"></i>
                </a>
                <a href="#" class="ud-btn btn-white2 bdrs60 btn-sm">
                    Download PDF
                </a>
            </div>

        </div>
    </div>

    {{-- Next Payment Card --}}
    <div class="col-xl-4">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
            <h4 class="title fz17 mb25">
                <i class="flaticon-protection mr10 text-thm"></i>
                Next Payment
            </h4>

            @if($nextPayment)
                <div class="text-center py-3">
                    <div class="fz13 text mb10">{{ $nextPayment->period_label }}</div>

                    {{-- Amount due --}}
                    <div class="fz30 fw700 dark-color mb5">
                        ₦{{ number_format($nextPayment->amount_due, 0) }}
                    </div>

                    {{-- Penalty if overdue --}}
                    @if($nextPayment->penalty_amount > 0)
                        <div class="fz13 text-danger mb5">
                            + ₦{{ number_format($nextPayment->penalty_amount, 0) }} penalty
                        </div>
                    @endif

                    {{-- Due date --}}
                    <div class="fz14 mb20
                        {{ $nextPayment->status === 'overdue' ? 'text-danger fw600' : 'text' }}">
                        Due: {{ $nextPayment->due_date->format('d F Y') }}
                        @if($nextPayment->status === 'overdue')
                            <br><span class="fz13">{{ $nextPayment->daysOverdue() }} days overdue</span>
                        @endif
                    </div>

                    {{-- Pay Now button (wired in Phase 4 with Paystack) --}}
                    <div class="d-grid">
                        <form method="POST" action="{{ route('tenant.payments.pay', $nextPayment) }}">
                            @csrf
                            <button type="submit" class="ud-btn btn-thm bdrs60">Pay Now</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="flaticon-checkbox fz40 text-success d-block mb15"></i>
                    <p class="fw600 dark-color mb5">All Clear!</p>
                    <p class="text fz13">No outstanding payments</p>
                </div>
            @endif

        </div>
    </div>

</div>
@endif
{{-- END ACTIVE LEASE ROW --}}


{{-- ================================================================
     ROW 3 — RECENT APPLICATIONS + PAYMENT HISTORY
================================================================ --}}
<div class="row">

    {{-- Recent Applications --}}
    <div class="col-xl-8">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
            <div class="d-flex justify-content-between align-items-center mb25">
                <h4 class="title fz17 mb0">My Applications</h4>
                <a href="{{ route('tenant.applications.index') }}"
                   class="text-thm fz14 fw500">
                    View All <i class="fas fa-arrow-right ml5"></i>
                </a>
            </div>

            @if($recentApplications->isEmpty())
                {{-- Empty state --}}
                <div class="text-center py-4">
                    <i class="flaticon-document fz40 text-muted d-block mb15"
                       style="color: #ccc;"></i>
                    <p class="text mb10">No applications yet.</p>
                    <a href="{{ route('properties.index') }}"
                       class="ud-btn btn-thm2 bdrs60 btn-sm">
                        Browse Properties <i class="fal fa-arrow-right-long"></i>
                    </a>
                </div>
            @else
                {{-- Applications list --}}
                @foreach($recentApplications as $application)
                    <div class="recent-activity d-flex align-items-center justify-content-between
                                py15 {{ !$loop->last ? 'bdrt1' : '' }}">
                        <div class="d-flex align-items-center gap-3">
                            {{-- Property thumbnail --}}
                            <div class="rounded overflow-hidden flex-shrink-0"
                                 style="width:50px;height:50px;">
                                <img src="{{ $application->property->getCoverPhotoUrl() }}"
                                     alt=""
                                     class="w-100 h-100"
                                     style="object-fit:cover;">
                            </div>
                            <div>
                                <p class="fw600 dark-color mb0 fz14">
                                    {{ Str::limit($application->property->title, 35) }}
                                </p>
                                <p class="text fz13 mb0">
                                    {{ $application->property->city }},
                                    {{ $application->property->state }}
                                    &middot;
                                    {{ $application->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <div class="text-end">
                            {{--
                                Status badge using statusColor() from the model.
                                Colors: secondary=pending, info=shortlisted,
                                        success=approved, danger=rejected
                            --}}
                            <span class="badge bg-{{ $application->statusColor() }}
                                         bg-opacity-10 text-{{ $application->statusColor() }}
                                         px-2 py-1 fz12 bdrs4">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    {{-- Payment History --}}
    <div class="col-xl-4">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
            <h4 class="title fz17 mb25">
                <i class="flaticon-protection mr10 text-thm"></i>
                Payment History
            </h4>

            @if($paymentHistory->isEmpty())
                <div class="text-center py-3">
                    <i class="flaticon-protection fz36 d-block mb10"
                       style="color:#ccc;"></i>
                    <p class="text fz13">No payments yet</p>
                </div>
            @else
                @foreach($paymentHistory as $payment)
                    <div class="d-flex align-items-center justify-content-between
                                py10 {{ !$loop->last ? 'bdrt1' : '' }}">
                        <div>
                            <p class="fw600 dark-color mb0 fz13">
                                {{ $payment->period_label }}
                            </p>
                            <p class="text fz12 mb0">
                                {{ $payment->paid_at?->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-end">
                            <p class="fw600 dark-color mb0 fz13">
                                ₦{{ number_format($payment->amount_paid, 0) }}
                            </p>
                            <span class="badge bg-success bg-opacity-10 text-success fz11">
                                Paid
                            </span>
                        </div>
                    </div>
                @endforeach

                <div class="d-grid mt20">
                    <a href="#" class="ud-btn btn-white2 bdrs60 btn-sm">
                        View All Payments <i class="fal fa-arrow-right-long"></i>
                    </a>
                </div>
            @endif

        </div>
    </div>

</div>
{{-- END ROW 3 --}}


{{-- ================================================================
     ROW 4 — MAINTENANCE REQUESTS (only if active lease)
================================================================ --}}
@if($activeLease && $recentMaintenance->isNotEmpty())
<div class="row">
    <div class="col-12">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
            <div class="d-flex justify-content-between align-items-center mb25">
                <h4 class="title fz17 mb0">
                    <i class="flaticon-repair mr10 text-thm"></i>
                    Recent Maintenance Requests
                </h4>
                <a href="#" class="text-thm fz14 fw500">
                    View All <i class="fas fa-arrow-right ml5"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb0">
                    <thead style="background:#f9f9f9;">
                        <tr>
                            <th class="fz14">Issue</th>
                            <th class="fz14">Category</th>
                            <th class="fz14">Priority</th>
                            <th class="fz14">Status</th>
                            <th class="fz14">Reported</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMaintenance as $request)
                            <tr>
                                <td class="fw600 dark-color fz14">
                                    {{ Str::limit($request->title, 35) }}
                                </td>
                                <td class="text fz13">
                                    {{ ucfirst($request->category) }}
                                </td>
                                <td>
                                    {{--
                                        Priority colors:
                                        low=success, medium=warning,
                                        high=danger, emergency=dark
                                    --}}
                                    <span class="badge bg-{{ $request->priorityColor() }}
                                                 bg-opacity-10 text-{{ $request->priorityColor() }}
                                                 px-2 py-1 fz12">
                                        {{ ucfirst($request->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $request->statusColor() }}
                                                 bg-opacity-10 text-{{ $request->statusColor() }}
                                                 px-2 py-1 fz12">
                                        {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                    </span>
                                </td>
                                <td class="text fz13">
                                    {{ $request->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endif
{{-- END ROW 4 --}}


{{-- ================================================================
     EMPTY STATE — No lease, show CTA to browse properties
================================================================ --}}
@if(!$stats['has_active_lease'])
<div class="row">
    <div class="col-12">
        <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30
                    text-center overflow-hidden position-relative">
            <i class="flaticon-home fz50 d-block mb20" style="color: #ccc;"></i>
            <h4 class="fw600 dark-color mb10">You don't have an active lease yet</h4>
            <p class="text mb25">
                Browse available properties, submit an application,
                and get approved to start your tenancy on Hutah.
            </p>
            <a href="{{ route('properties.index') }}"
               class="ud-btn btn-thm bdrs60">
                Browse Available Properties
                <i class="fal fa-arrow-right-long"></i>
            </a>
        </div>
    </div>
</div>
@endif

@endsection