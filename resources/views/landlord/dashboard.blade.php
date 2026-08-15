{{--
|--------------------------------------------------------------------------
| Landlord Dashboard
|--------------------------------------------------------------------------
| Shows the landlord's key metrics, recent payments, and property statuses.
| Data is passed from LandlordDashboardController (to be updated later).
| For now we use safe fallbacks with ?? 0 so it works immediately.
--}}
@extends('layouts.landlord')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Overview</li>
@endsection

@section('content')

{{-- ================================================================
     ROW 1 — STAT CARDS
================================================================ --}}
<div class="row">

    {{-- Total Properties --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="avatar-md bg-primary bg-opacity-10 rounded mb-3">
                            <iconify-icon icon="solar:buildings-2-broken"
                                          class="fs-32 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-1">Total Properties</p>
                        <h3 class="text-dark fw-bold mb-0">
                            {{ $stats['total_properties'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary-subtle text-primary fs-12 px-2 py-1">
                            {{ $stats['available_properties'] ?? 0 }} Available
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Tenants --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="avatar-md bg-success bg-opacity-10 rounded mb-3">
                            <iconify-icon icon="solar:users-group-two-rounded-broken"
                                          class="fs-32 text-success avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-1">Active Tenants</p>
                        <h3 class="text-dark fw-bold mb-0">
                            {{ $stats['active_tenants'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-warning-subtle text-warning fs-12 px-2 py-1">
                            {{ $stats['pending_applications'] ?? 0 }} Pending
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Revenue --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="avatar-md bg-info bg-opacity-10 rounded mb-3">
                            <iconify-icon icon="solar:money-bag-broken"
                                          class="fs-32 text-info avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-1">Monthly Revenue</p>
                        <h3 class="text-dark fw-bold mb-0">
                            ₦{{ number_format($stats['monthly_revenue'] ?? 0, 0) }}
                        </h3>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-danger-subtle text-danger fs-12 px-2 py-1">
                            {{ $stats['overdue_payments'] ?? 0 }} Overdue
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Maintenance Requests --}}
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="avatar-md bg-warning bg-opacity-10 rounded mb-3">
                            <iconify-icon icon="solar:tools-broken"
                                          class="fs-32 text-warning avatar-title">
                            </iconify-icon>
                        </div>
                        <p class="text-muted mb-1">Maintenance</p>
                        <h3 class="text-dark fw-bold mb-0">
                            {{ $stats['open_maintenance'] ?? 0 }}
                        </h3>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success-subtle text-success fs-12 px-2 py-1">
                            Open Requests
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- END ROW 1 --}}


{{-- ================================================================
     ROW 2 — REVENUE CHART + PROPERTY STATUS BREAKDOWN
================================================================ --}}
<div class="row">

    {{-- Revenue Chart (last 6 months) --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Rent Collection Overview</h4>
                    <p class="text-muted fs-13 mb-0">Monthly rent collected vs. expected</p>
                </div>
                <div class="dropdown">
                    <a href="#"
                       class="dropdown-toggle btn btn-sm btn-outline-light rounded"
                       data-bs-toggle="dropdown">
                        Last 6 Months
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="#!" class="dropdown-item">Last 3 Months</a>
                        <a href="#!" class="dropdown-item">Last 6 Months</a>
                        <a href="#!" class="dropdown-item">This Year</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="rentCollectionChart" class="apex-charts" style="min-height:300px;"></div>
            </div>
            <div class="card-footer p-2 bg-light-subtle text-center">
                <div class="row g-3">
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Total Collected</p>
                        <p class="text-dark fs-18 fw-medium mb-0">
                            ₦{{ number_format($stats['total_collected'] ?? 0, 0) }}
                        </p>
                    </div>
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Total Expenses</p>
                        <p class="text-dark fs-18 fw-medium mb-0">
                            ₦{{ number_format($stats['total_expenses'] ?? 0, 0) }}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted mb-1">Net Profit</p>
                        <p class="text-success fs-18 fw-medium mb-0">
                            ₦{{ number_format(($stats['total_collected'] ?? 0) - ($stats['total_expenses'] ?? 0), 0) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Property Status Breakdown --}}
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Property Status</h4>
            </div>
            <div class="card-body">
                <div id="propertyStatusChart" class="apex-charts" style="min-height:220px;"></div>

                <div class="mt-3">
                    {{-- Available --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success rounded-circle p-1">&nbsp;</span>
                            <span class="text-muted fs-13">Available</span>
                        </div>
                        <span class="fw-semibold">{{ $stats['available_properties'] ?? 0 }}</span>
                    </div>
                    {{-- Occupied --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-circle p-1">&nbsp;</span>
                            <span class="text-muted fs-13">Occupied</span>
                        </div>
                        <span class="fw-semibold">{{ $stats['occupied_properties'] ?? 0 }}</span>
                    </div>
                    {{-- Draft --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-warning rounded-circle p-1">&nbsp;</span>
                            <span class="text-muted fs-13">Draft</span>
                        </div>
                        <span class="fw-semibold">{{ $stats['draft_properties'] ?? 0 }}</span>
                    </div>
                    {{-- Unavailable --}}
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary rounded-circle p-1">&nbsp;</span>
                            <span class="text-muted fs-13">Unavailable</span>
                        </div>
                        <span class="fw-semibold">{{ $stats['unavailable_properties'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
            <div class="card-footer border-top">
                <a href="{{ route('landlord.properties.index') }}" class="link-dark fw-medium">
                    View All Properties <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        </div>
    </div>

</div>
{{-- END ROW 2 --}}


{{-- ================================================================
     ROW 3 — MY PROPERTIES TABLE + QUICK ACTIONS
================================================================ --}}
<div class="row">

    {{-- My Properties (recent 5) --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">My Properties</h4>
                <a href="{{ route('landlord.properties.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Add Property
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>Property</th>
                                <th>Location</th>
                                <th>Rent</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProperties ?? [] as $property)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            {{-- Cover photo thumbnail --}}
                                            <div class="avatar-sm rounded overflow-hidden flex-shrink-0"
                                                 style="width:40px;height:40px;">
                                                <img src="{{ $property->getCoverPhotoUrl() }}"
                                                     alt=""
                                                     class="w-100 h-100"
                                                     style="object-fit:cover;">
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold text-dark">
                                                    {{ Str::limit($property->title, 30) }}
                                                </p>
                                                <p class="mb-0 text-muted fs-12">
                                                    {{ $property->property_type }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mb-0 text-muted fs-13">
                                            {{ $property->city }}, {{ $property->state }}
                                        </p>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-dark">
                                            {{ $property->formattedRent() }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'available'   => 'success',
                                                'occupied'    => 'primary',
                                                'draft'       => 'warning',
                                                'unavailable' => 'secondary',
                                            ];
                                            $color = $statusColors[$property->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}-subtle text-{{ $color }} px-2 py-1 fs-12">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('properties.show', $property) }}"
                                                class="btn btn-light btn-sm"
                                                title="View">
                                                    <iconify-icon icon="solar:eye-broken" class="fs-16"></iconify-icon>
                                            </a>
                                            <a href="{{ route('landlord.properties.edit', $property) }}"
                                               class="btn btn-soft-primary btn-sm"
                                               title="Edit">
                                                <iconify-icon icon="solar:pen-2-broken" class="fs-16"></iconify-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="ri-community-line fs-32 d-block mb-2"></i>
                                        No properties yet.
                                        <a href="{{ route('landlord.properties.create') }}"
                                           class="d-block mt-2 btn btn-primary btn-sm mx-auto"
                                           style="width:fit-content;">
                                            Add Your First Property
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if(($recentProperties ?? collect())->count() > 0)
                <div class="card-footer border-top text-end">
                    <a href="{{ route('landlord.properties.index') }}" class="link-dark fw-medium">
                        View All Properties <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Quick Actions + Upcoming Payments --}}
    <div class="col-xl-4">

        {{-- Quick Actions Card --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('landlord.properties.create') }}"
                       class="btn btn-primary">
                        <i class="ri-add-circle-line me-2"></i> Add New Property
                    </a>
                    <a href="#" class="btn btn-outline-success">
                        <i class="ri-file-paper-2-line me-2"></i> View Leases
                    </a>
                    <a href="{{ route('landlord.maintenance.index') }}" class="btn btn-outline-warning">
                        <i class="ri-tools-line me-2"></i> Maintenance Requests
                    </a>
                    <a href="{{ route('landlord.messages.index') }}" class="btn btn-outline-info">
                        <i class="ri-discuss-line me-2"></i> Messages
                    </a>
                </div>
            </div>
        </div>

        {{-- Upcoming Rent Due --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Upcoming Rent Due</h4>
            </div>
            <div class="card-body p-0">
                @forelse($upcomingPayments ?? [] as $payment)
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div>
                            <p class="mb-0 fw-semibold text-dark fs-13">
                                {{ $payment->lease->tenant->name ?? 'Tenant' }}
                            </p>
                            <p class="mb-0 text-muted fs-12">
                                Due: {{ $payment->due_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-end">
                            <p class="mb-0 fw-semibold text-dark fs-13">
                                ₦{{ number_format($payment->amount, 0) }}
                            </p>
                            @if($payment->daysOverdue() > 0)
                                <span class="badge bg-danger-subtle text-danger fs-11">
                                    {{ $payment->daysOverdue() }}d overdue
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning fs-11">
                                    Due soon
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="ri-calendar-check-line fs-32 d-block mb-2"></i>
                        No upcoming payments
                    </div>
                @endforelse
            </div>
            @if(($upcomingPayments ?? collect())->count() > 0)
                <div class="card-footer border-top">
                    <a href="#" class="link-dark fw-medium">
                        View All Payments <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
{{-- END ROW 3 --}}


{{-- ================================================================
     ROW 4 — RECENT MAINTENANCE REQUESTS
================================================================ --}}
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Recent Maintenance Requests</h4>
                <a href="#" class="btn btn-sm btn-outline-light rounded">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-hover table-centered mb-0">
                        <thead class="bg-light-subtle">
                            <tr>
                                <th>Property</th>
                                <th>Issue</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Reported</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMaintenance ?? [] as $request)
                                <tr>
                                    <td class="fw-medium text-dark">
                                        {{ Str::limit($request->property->title ?? '—', 25) }}
                                    </td>
                                    <td>{{ Str::limit($request->title, 35) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $request->priorityColor() }}-subtle text-{{ $request->priorityColor() }} px-2 py-1 fs-12">
                                            {{ ucfirst($request->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $request->statusColor() }}-subtle text-{{ $request->statusColor() }} px-2 py-1 fs-12">
                                            {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                        </span>
                                    </td>
                                    <td class="text-muted fs-13">
                                        {{ $request->created_at->diffForHumans() }}
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-light btn-sm">
                                            <iconify-icon icon="solar:eye-broken" class="fs-16"></iconify-icon>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="ri-tools-line fs-32 d-block mb-2"></i>
                                        No maintenance requests yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- END ROW 4 --}}

@endsection


@push('scripts')
{{-- ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
/**
 * Rent Collection Bar Chart
 * Shows collected vs expected rent over the last 6 months
 */
document.addEventListener('DOMContentLoaded', function () {

    // ── Rent Collection Chart ──────────────────────────────
    const rentOptions = {
        chart: {
            type: 'bar',
            height: 300,
            toolbar: { show: false },
        },
        series: [
            {
                name: 'Collected',
                data: {!! json_encode($chartData['collected'] ?? [0,0,0,0,0,0]) !!}
            },
            {
                name: 'Expected',
                data: {!! json_encode($chartData['expected'] ?? [0,0,0,0,0,0]) !!}
            }
        ],
        xaxis: {
            categories: {!! json_encode($chartData['months'] ?? ['Nov','Dec','Jan','Feb','Mar','Apr']) !!},
        },
        colors: ['#0d6efd', '#e9ecef'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '60%',
            }
        },
        dataLabels: { enabled: false },
        legend: { position: 'top' },
        yaxis: {
            labels: {
                formatter: val => '₦' + (val/1000).toFixed(0) + 'k'
            }
        },
        tooltip: {
            y: {
                formatter: val => '₦' + val.toLocaleString()
            }
        }
    };

    const rentChart = new ApexCharts(
        document.querySelector('#rentCollectionChart'),
        rentOptions
    );
    rentChart.render();

    // ── Property Status Donut Chart ───────────────────────
    const statusOptions = {
        chart: {
            type: 'donut',
            height: 220,
        },
        series: [
            {{ $stats['available_properties'] ?? 0 }},
            {{ $stats['occupied_properties'] ?? 0 }},
            {{ $stats['draft_properties'] ?? 0 }},
            {{ $stats['unavailable_properties'] ?? 0 }}
        ],
        labels: ['Available', 'Occupied', 'Draft', 'Unavailable'],
        colors: ['#198754', '#0d6efd', '#ffc107', '#6c757d'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            }
                        }
                    }
                }
            }
        }
    };

    const statusChart = new ApexCharts(
        document.querySelector('#propertyStatusChart'),
        statusOptions
    );
    statusChart.render();

});
</script>
@endpush