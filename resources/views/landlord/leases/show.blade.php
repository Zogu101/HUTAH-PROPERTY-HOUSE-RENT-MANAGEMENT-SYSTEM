{{--
|--------------------------------------------------------------------------
| Landlord — Lease Detail
|--------------------------------------------------------------------------
| Full detail of a single lease including payment history.
| Route: GET /landlord/leases/{lease}
| Controller: LeaseController@landlordShow
--}}
@extends('layouts.landlord')

@section('title', 'Lease — ' . $lease->tenant->name)
@section('page_title', 'Lease Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('landlord.leases.index') }}">Leases</a>
    </li>
    <li class="breadcrumb-item active">{{ $lease->tenant->name }}</li>
@endsection

@section('content')

<div class="row g-4">

    {{-- ================================================================
         LEFT — Lease & Payment Details
    ================================================================ --}}
    <div class="col-xl-8">

        {{-- Lease Terms Card --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Lease Agreement</h4>
                <div class="d-flex gap-2 align-items-center">
                    {{-- Status badge --}}
                    @php
                        $statusConfig = [
                            'active'     => ['color' => 'success', 'label' => 'Active'],
                            'expired'    => ['color' => 'secondary', 'label' => 'Expired'],
                            'terminated' => ['color' => 'danger', 'label' => 'Terminated'],
                        ];
                        $sc = $statusConfig[$lease->status];
                    @endphp
                    <span class="badge bg-{{ $sc['color'] }}-subtle
                                 text-{{ $sc['color'] }} px-3 py-2 fs-13">
                        {{ $sc['label'] }}
                    </span>

                    {{-- PDF Download --}}
                    <a href="{{ route('landlord.leases.pdf', $lease) }}"
                       class="btn btn-outline-primary btn-sm">
                        <iconify-icon icon="solar:file-download-broken" class="fs-16 me-1"></iconify-icon>
                        Download PDF
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Property</p>
                        <p class="fw-semibold mb-0">{{ $lease->property->title }}</p>
                        <p class="text-muted fz13 mb-0">
                            {{ $lease->property->address }},
                            {{ $lease->property->city }},
                            {{ $lease->property->state }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Tenant</p>
                        <p class="fw-semibold mb-0">{{ $lease->tenant->name }}</p>
                        <p class="text-muted fz13 mb-0">{{ $lease->tenant->email }}</p>
                        @if($lease->tenant->phone)
                            <p class="text-muted fz13 mb-0">{{ $lease->tenant->phone }}</p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Rent Amount</p>
                        <p class="fw-semibold mb-0">
                            ₦{{ number_format($lease->rent_amount, 0) }}
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Frequency</p>
                        <p class="fw-semibold mb-0">
                            {{ ucfirst(str_replace('_', '-', $lease->rent_frequency)) }}
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Caution Deposit</p>
                        <p class="fw-semibold mb-0">
                            @if($lease->caution_deposit)
                                ₦{{ number_format($lease->caution_deposit, 0) }}
                                <span class="badge fz11 {{ $lease->caution_paid ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                    {{ $lease->caution_paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Total Collected</p>
                        <p class="fw-semibold text-success mb-0">
                            ₦{{ number_format($totalCollected, 0) }}
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Lease Start</p>
                        <p class="fw-semibold mb-0">
                            {{ $lease->start_date->format('d F Y') }}
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Lease End</p>
                        <p class="fw-semibold mb-0
                            {{ $lease->isExpiringSoon(60) ? 'text-warning' : '' }}">
                            {{ $lease->end_date->format('d F Y') }}
                        </p>
                        @if($lease->isActive() && $lease->isExpiringSoon(60))
                            <p class="text-warning fz12 mb-0">
                                ⚠ {{ $lease->daysUntilExpiry() }} days remaining
                            </p>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Duration</p>
                        <p class="fw-semibold mb-0">
                            {{ $lease->start_date->diffInMonths($lease->end_date) }} months
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p class="text-muted small mb-1">Overdue Payments</p>
                        <p class="fw-semibold mb-0 {{ $overdueCount > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $overdueCount }}
                        </p>
                    </div>

                    {{-- Termination info if applicable --}}
                    @if($lease->isTerminated())
                        <div class="col-12">
                            <div class="alert alert-danger mb-0 p-3">
                                <strong>Terminated:</strong>
                                {{ $lease->terminated_at?->format('d F Y') }}
                                @if($lease->termination_reason)
                                    <br>
                                    <span class="fz13">{{ $lease->termination_reason }}</span>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Payment History Table --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    Payment History
                    <span class="badge bg-primary-subtle text-primary ms-2">
                        {{ $lease->rentPayments->count() }}
                    </span>
                </h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>Period</th>
                                <th>Amount Due</th>
                                <th>Penalty</th>
                                <th>Amount Paid</th>
                                <th>Due Date</th>
                                <th>Paid On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lease->rentPayments as $payment)
                                <tr>
                                    <td class="fw-semibold fz13">
                                        {{ $payment->period_label }}
                                    </td>
                                    <td class="fz13">
                                        ₦{{ number_format($payment->amount_due, 0) }}
                                    </td>
                                    <td class="fz13 {{ $payment->penalty_amount > 0 ? 'text-danger' : 'text-muted' }}">
                                        @if($payment->penalty_amount > 0)
                                            ₦{{ number_format($payment->penalty_amount, 0) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="fz13 fw-semibold">
                                        @if($payment->amount_paid > 0)
                                            ₦{{ number_format($payment->amount_paid, 0) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-muted fz13">
                                        {{ $payment->due_date->format('d M Y') }}
                                    </td>
                                    <td class="text-muted fz13">
                                        {{ $payment->paid_at ? $payment->paid_at->format('d M Y') : '—' }}
                                    </td>
                                    <td>
                                        @php
                                            $paymentColors = [
                                                'paid'           => 'success',
                                                'unpaid'         => 'warning',
                                                'overdue'        => 'danger',
                                                'partially_paid' => 'info',
                                            ];
                                            $pc = $paymentColors[$payment->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $pc }}-subtle
                                                     text-{{ $pc }} px-2 py-1 fz12">
                                            {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No payment records yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- ================================================================
         RIGHT — Property Summary + Quick Actions
    ================================================================ --}}
    <div class="col-xl-4">

        {{-- Property Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Property</h4>
            </div>
            <div class="card-body">
                <div class="rounded overflow-hidden mb-3" style="height:130px;">
                    <img src="{{ $lease->property->getCoverPhotoUrl() }}"
                         alt=""
                         class="w-100 h-100"
                         style="object-fit:cover;">
                </div>
                <p class="fw-semibold text-dark mb-1 fz14">
                    {{ $lease->property->title }}
                </p>
                <p class="text-muted fz13 mb-2">
                    <i class="ri-map-pin-line me-1"></i>
                    {{ $lease->property->city }}, {{ $lease->property->state }}
                </p>
                <a href="{{ route('landlord.properties.edit', $lease->property) }}"
                   class="btn btn-outline-primary btn-sm w-100">
                    View Property
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Actions</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    {{-- Download PDF --}}
                    <a href="{{ route('landlord.leases.pdf', $lease) }}"
                       class="btn btn-primary">
                        <i class="ri-file-download-line me-2"></i>
                        Download Lease PDF
                    </a>
                    {{-- Message Tenant (Phase 5) --}}
                    <a href="#" class="btn btn-outline-primary">
                        <i class="ri-discuss-line me-2"></i>
                        Message Tenant
                    </a>
                </div>
            </div>
        </div>

        {{-- Back --}}
        <a href="{{ route('landlord.leases.index') }}"
           class="btn btn-outline-secondary w-100">
            <i class="ri-arrow-left-line me-1"></i> Back to Leases
        </a>

    </div>

</div>

@endsection